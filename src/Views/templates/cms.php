<?php

use App\Models\Rubrique;
use App\Models\Media;

// IMPORTANT:
// Ce fichier est parfois inclus depuis l'intérieur d'une méthode (scope fonction).
// Dans ce cas, les variables définies ici ne sont pas dans le scope global PHP,
// et `global $rubriqueModel;` renverrait null.
// On stocke donc les dépendances dans $GLOBALS pour éviter le bug.

$GLOBALS['cms_rubriqueModel'] = new Rubrique();

// Media model is created lazily because this file can be included from different scopes.
$GLOBALS['cms_mediaModel'] = null;

// IMPORTANT : on ne "cache" pas le statut admin, on le recalculera au moment d'afficher le bouton
// (ça évite des faux négatifs si la session a été mise à jour).
$GLOBALS['cms_isAdmin'] = null;

function cms_get(string $slug, string $defaultTitle, string $defaultContent): array
{
    $model = $GLOBALS['cms_rubriqueModel'] ?? null;
    if (!$model) {
        $model = new Rubrique();
        $GLOBALS['cms_rubriqueModel'] = $model;
    }
    return $model->ensure($slug, $defaultTitle, $defaultContent);
}

function cms_csrf_token(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['csrf_token'];
}

function cms_edit_button(string $slug, string $redirect): string
{
    $isAdmin = !empty($_SESSION['user']) && (strtolower(trim((string)($_SESSION['user']['role'] ?? ''))) === 'admin');
    if (!$isAdmin) return '';

    $slugEnc = urlencode($slug);
    $redirectEnc = urlencode($redirect);

    return '<a class="btn btn-sm btn-outline-primary ms-2" href="index.php?url=admin_edit_rubrique&slug='
        . $slugEnc . '&redirect=' . $redirectEnc . '">Modifier</a>';
}

function cms_toggle_button(string $slug, string $redirect, bool $active): string
{
    $isAdmin = !empty($_SESSION['user']) && (strtolower(trim((string)($_SESSION['user']['role'] ?? ''))) === 'admin');
    if (!$isAdmin) return '';

    $csrf = htmlspecialchars(cms_csrf_token());
    $label = $active ? 'Masquer' : 'Afficher';
    $btnClass = $active ? 'btn-outline-danger' : 'btn-outline-success';
    $next = $active ? 0 : 1;

    ob_start();
    ?>
    <form method="post" action="index.php?url=admin_rubrique_toggle" class="d-inline">
        <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
        <input type="hidden" name="slug" value="<?= htmlspecialchars($slug) ?>">
        <input type="hidden" name="active" value="<?= (int)$next ?>">
        <button type="submit" class="btn btn-sm <?= $btnClass ?> ms-2" onclick="return confirm('<?= $active ? "Masquer cette rubrique ?" : "Afficher cette rubrique ?" ?>');">
            <?= htmlspecialchars($label) ?>
        </button>
    </form>
    <?php
    return ob_get_clean();
}

/**
 * Render a small photo block for a CMS section (rubrique).
 * - If user is not admin and there are no photos, it returns an empty string.
 */
function cms_media_block(string $slug, string $redirect, string $title = 'Photos'): string
{
    $isAdmin = !empty($_SESSION['user']) && (strtolower(trim((string)($_SESSION['user']['role'] ?? ''))) === 'admin');

    $model = $GLOBALS['cms_mediaModel'] ?? null;
    if (!$model) {
        try {
            $model = new Media();
            $GLOBALS['cms_mediaModel'] = $model;
        } catch (\Throwable $e) {
            $model = null;
        }
    }

    $photos = [];
    if ($model) {
        try {
            $photos = $model->listByRubrique($slug, 12);
        } catch (\Throwable $e) {
            $photos = [];
        }
    }

    if (empty($photos) && !$isAdmin) {
        return '';
    }

    $manageHref = 'index.php?url=admin_rubrique_media&slug=' . urlencode($slug) . '&redirect=' . urlencode($redirect);

    ob_start();
    ?>
    <div class="mt-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="small text-muted fw-semibold"><?= htmlspecialchars($title) ?></div>
            <?php if ($isAdmin): ?>
                <a class="btn btn-sm btn-outline-primary" href="<?= htmlspecialchars($manageHref) ?>">
                    <i class="bi bi-images"></i> Gérer
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($photos)): ?>
            <div class="alert alert-light border rounded-4 mt-2 mb-0">
                Aucune photo pour cette rubrique.
                <?php if ($isAdmin): ?>
                    <span>Ajoute-en via “Gérer”.</span>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="row g-2 mt-1">
                <?php foreach ($photos as $p): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="/uploads/<?= htmlspecialchars($p['filename']) ?>" target="_blank" class="text-decoration-none">
                            <div class="card shadow-sm rounded-4 h-100">
                                <img
                                    src="/uploads/<?= htmlspecialchars($p['filename']) ?>"
                                    alt="<?= htmlspecialchars($p['alt'] ?? '') ?>"
                                    style="width:100%; height:120px; object-fit:cover; border-top-left-radius:1.5rem; border-top-right-radius:1.5rem;"
                                >
                                <div class="card-body p-2">
                                    <div class="small text-muted text-truncate"><?= htmlspecialchars($p['alt'] ?? '') ?></div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
