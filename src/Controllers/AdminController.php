<?php

namespace App\Controllers;

use App\Models\Rubrique;
use App\Models\Media;

class AdminController
{
    private function csrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string)$_SESSION['csrf_token'];
    }

    private function csrfCheck(): void
    {
        $token = (string)($_POST['csrf_token'] ?? '');
        $session = (string)($_SESSION['csrf_token'] ?? '');
        if ($token === '' || $session === '' || !hash_equals($session, $token)) {
            http_response_code(403);
            echo "Requête refusée (CSRF).";
            exit;
        }
    }

    private function requireAdmin(): void
    {
        $role = strtolower(trim((string)($_SESSION['user']['role'] ?? '')));
        if (empty($_SESSION['user']) || $role !== 'admin') {
            header('Location: index.php?url=login');
            exit;
        }
    }

    private function sanitizeSlug(string $slug): string
    {
        // slug autorisé: lettres/chiffres/_/-
        if (!preg_match('/^[a-z0-9_-]{2,100}$/', $slug)) {
            return '';
        }
        return $slug;
    }

    private function sanitizeRedirect(string $redirect): string
    {
        // redirection vers une route simple (home, entrainement, ping_vr, profil...)
        if (!preg_match('/^[a-z0-9_-]{2,60}$/', $redirect)) {
            return 'home';
        }
        return $redirect;
    }

    public function editRubrique(): void
    {
        $this->requireAdmin();

        $slug = $this->sanitizeSlug((string)($_GET['slug'] ?? ''));
        $redirect = $this->sanitizeRedirect((string)($_GET['redirect'] ?? 'home'));

        if ($slug === '') {
            header("Location: index.php?url={$redirect}");
            exit;
        }

        $model = new Rubrique();

        // Crée une rubrique vide si elle n'existe pas encore
        $rubrique = $model->ensure($slug, "Titre", "<p>Contenu…</p>");

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim((string)($_POST['title'] ?? ''));
            $content = (string)($_POST['content'] ?? '');

            if ($title === '') {
                $errors[] = "Le titre est obligatoire.";
            }

            if (empty($errors)) {
                $model->upsertBySlug($slug, $title, $content);
                header("Location: index.php?url={$redirect}");
                exit;
            }

            $rubrique['title'] = $title;
            $rubrique['content'] = $content;
        }

        require __DIR__ . '/../Views/admin/edit_rubrique.php';
    }

    public function rubriques(): void
    {
        $this->requireAdmin();

        $model = new Rubrique();
        $rubriques = $model->listAll();

        // CSRF token utilisé par les formulaires de création / masquage
        $csrfToken = $this->csrfToken();

        require __DIR__ . '/../Views/admin/rubriques.php';
    }

    public function createRubrique(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=admin_rubriques');
            exit;
        }
        $this->csrfCheck();

        $rawSlug = (string)($_POST['slug'] ?? '');
        $title = trim((string)($_POST['title'] ?? ''));
        $content = (string)($_POST['content'] ?? '');

        // slug propre (ascii, -, _)
        $slug = strtolower(trim($rawSlug));
        $slug = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $slug);
        $slug = preg_replace('/[^a-z0-9_-]+/', '-', (string)$slug);
        $slug = trim((string)$slug, '-');

        if ($slug === '' || !preg_match('/^[a-z0-9_-]{2,100}$/', $slug)) {
            header('Location: index.php?url=admin_rubriques&err=slug');
            exit;
        }
        if ($title === '') {
            header('Location: index.php?url=admin_rubriques&err=title');
            exit;
        }

        try {
            $model = new Rubrique();
            $model->create($slug, $title, $content);
            header('Location: index.php?url=admin_rubriques&ok=created');
            exit;
        } catch (\Throwable $e) {
            // slug déjà existant ou autre erreur
            header('Location: index.php?url=admin_rubriques&err=create');
            exit;
        }
    }

    public function toggleRubrique(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=admin_rubriques');
            exit;
        }
        $this->csrfCheck();

        $slug = $this->sanitizeSlug((string)($_POST['slug'] ?? ''));
        $active = (int)($_POST['active'] ?? 1);
        $active = $active === 1 ? 1 : 0;

        if ($slug === '') {
            header('Location: index.php?url=admin_rubriques');
            exit;
        }

        $model = new Rubrique();
        $model->setActive($slug, $active === 1);

        header('Location: index.php?url=admin_rubriques');
        exit;
    }

    public function media(): void
    {
        $this->requireAdmin();

        $model = new Media();
        $csrfToken = $this->csrfToken();
        $errors = [];
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->csrfCheck();

            $page = strtolower(trim((string)($_POST['page'] ?? 'home')));
            if (!preg_match('/^[a-z0-9_-]{2,60}$/', $page)) {
                $page = 'home';
            }

            $alt = trim((string)($_POST['alt'] ?? ''));

            if (!isset($_FILES['photo'])) {
                $errors[] = "Aucun fichier reçu.";
            } else {
                // Supporte 1 ou plusieurs fichiers (input multiple)
                $files = $_FILES['photo'];
                $count = is_array($files['name']) ? count($files['name']) : 1;

                for ($i = 0; $i < $count; $i++) {
                    $name = is_array($files['name']) ? $files['name'][$i] : $files['name'];
                    $tmp = is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'];
                    $err = is_array($files['error']) ? $files['error'][$i] : $files['error'];
                    $size = is_array($files['size']) ? $files['size'][$i] : $files['size'];

                    if ($err === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }

                    if ($err !== UPLOAD_ERR_OK) {
                        $errors[] = "Erreur d'upload pour $name.";
                        continue;
                    }

                    if ($size > 6 * 1024 * 1024) {
                        $errors[] = "Le fichier $name est trop lourd (max 6 Mo).";
                        continue;
                    }

                    $finfo = new \finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->file($tmp);
                    $allowed = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp',
                        'image/gif'  => 'gif',
                    ];
                    if (!isset($allowed[$mime])) {
                        $errors[] = "Format non autorisé pour $name (jpg/png/webp/gif).";
                        continue;
                    }

                    $ext = $allowed[$mime];
                    $safeBase = bin2hex(random_bytes(16));
                    $filename = $safeBase . '.' . $ext;

                    $uploadDir = __DIR__ . '/../../public/uploads';
                    if (!is_dir($uploadDir)) {
                        @mkdir($uploadDir, 0775, true);
                    }

                    $dest = $uploadDir . '/' . $filename;
                    if (!move_uploaded_file($tmp, $dest)) {
                        $errors[] = "Impossible de sauvegarder $name.";
                        continue;
                    }

                    // Alt par défaut = nom original sans extension
                    $altForThis = $alt;
                    if ($altForThis === '') {
                        $altForThis = preg_replace('/\.[a-zA-Z0-9]{2,5}$/', '', (string)$name);
                    }

                    $model->create($page, $filename, (string)$name, $altForThis);
                }
            }

            if (empty($errors)) {
                $success = "Photo(s) ajoutée(s).";
            }
        }

        $photos = $model->listAll();
        require __DIR__ . '/../Views/admin/media.php';
    }

    public function deleteMedia(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=admin_media');
            exit;
        }
        $this->csrfCheck();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?url=admin_media');
            exit;
        }

        $model = new Media();
        $photo = $model->find($id);
        if ($photo) {
            $path = __DIR__ . '/../../public/uploads/' . $photo['filename'];
            if (is_file($path)) {
                @unlink($path);
            }
            $model->delete($id);
        }

        header('Location: index.php?url=admin_media');
        exit;
    }

    /**
     * Gestion des photos attachées à une rubrique (par slug)
     * URL: index.php?url=admin_rubrique_media&slug=...&redirect=...
     */
    public function rubriqueMedia(): void
    {
        $this->requireAdmin();

        $slug = $this->sanitizeSlug((string)($_GET['slug'] ?? ''));
        $redirect = $this->sanitizeRedirect((string)($_GET['redirect'] ?? 'home'));
        if ($slug === '') {
            header('Location: index.php?url=admin_rubriques');
            exit;
        }

        $model = new Media();
        $csrfToken = $this->csrfToken();
        $errors = [];
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->csrfCheck();

            $alt = trim((string)($_POST['alt'] ?? ''));

            if (!isset($_FILES['photo'])) {
                $errors[] = "Aucun fichier reçu.";
            } else {
                $files = $_FILES['photo'];
                $count = is_array($files['name']) ? count($files['name']) : 1;

                for ($i = 0; $i < $count; $i++) {
                    $name = is_array($files['name']) ? $files['name'][$i] : $files['name'];
                    $tmp = is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'];
                    $err = is_array($files['error']) ? $files['error'][$i] : $files['error'];
                    $size = is_array($files['size']) ? $files['size'][$i] : $files['size'];

                    if ($err === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }
                    if ($err !== UPLOAD_ERR_OK) {
                        $errors[] = "Erreur d'upload pour $name.";
                        continue;
                    }
                    if ($size > 6 * 1024 * 1024) {
                        $errors[] = "Le fichier $name est trop lourd (max 6 Mo).";
                        continue;
                    }

                    $finfo = new \finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->file($tmp);
                    $allowed = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp',
                        'image/gif'  => 'gif',
                    ];
                    if (!isset($allowed[$mime])) {
                        $errors[] = "Format non autorisé pour $name (jpg/png/webp/gif).";
                        continue;
                    }

                    $ext = $allowed[$mime];
                    $safeBase = bin2hex(random_bytes(16));
                    $filename = $safeBase . '.' . $ext;

                    $uploadDir = __DIR__ . '/../../public/uploads';
                    if (!is_dir($uploadDir)) {
                        @mkdir($uploadDir, 0775, true);
                    }

                    $dest = $uploadDir . '/' . $filename;
                    if (!move_uploaded_file($tmp, $dest)) {
                        $errors[] = "Impossible de sauvegarder $name.";
                        continue;
                    }

                    $altForThis = $alt;
                    if ($altForThis === '') {
                        $altForThis = preg_replace('/\.[a-zA-Z0-9]{2,5}$/', '', (string)$name);
                    }

                    // On stocke aussi la page (redirect) pour faciliter un tri éventuel.
                    $model->createForRubrique($redirect, $slug, $filename, (string)$name, (string)$altForThis);
                }
            }

            if (empty($errors)) {
                $success = "Photo(s) ajoutée(s).";
            }
        }

        $photos = $model->listByRubrique($slug, 200);
        require __DIR__ . '/../Views/admin/rubrique_media.php';
    }

    public function deleteRubriqueMedia(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=admin_rubriques');
            exit;
        }
        $this->csrfCheck();

        $slug = $this->sanitizeSlug((string)($_POST['slug'] ?? ''));
        $redirect = $this->sanitizeRedirect((string)($_POST['redirect'] ?? 'home'));
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0 || $slug === '') {
            header('Location: index.php?url=admin_rubriques');
            exit;
        }

        $model = new Media();
        $photo = $model->find($id);
        if ($photo) {
            $path = __DIR__ . '/../../public/uploads/' . $photo['filename'];
            if (is_file($path)) {
                @unlink($path);
            }
            $model->delete($id);
        }

        header('Location: index.php?url=admin_rubrique_media&slug=' . urlencode($slug) . '&redirect=' . urlencode($redirect));
        exit;
    }
}
