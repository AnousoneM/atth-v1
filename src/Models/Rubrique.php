<?php

namespace App\Models;

use PDO;

class Rubrique
{
    /**
     * MySQL en utf8 (3 octets) n'accepte pas les caractères 4-octets (emojis).
     * Pour éviter un crash lors des inserts/updates, on retire ces caractères.
     * (Si ta BDD est en utf8mb4, cette fonction ne pose aucun souci.)
     */
    private function strip4ByteChars(string $value): string
    {
        // Retire les points de code > U+FFFF (emojis, certains symboles…)
        return (string)preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $value);
    }

    /**
     * Récupère une rubrique par slug (ou null).
     */
    public function findBySlug(string $slug): ?array
    {
        $pdo = Database::createInstancePDO();
        if (!$pdo) return null;

        // Compat: si la colonne is_active n'existe pas encore (BDD déjà créée),
        // on retombe sur une requête sans ce champ.
        try {
            $stmt = $pdo->prepare("SELECT id, slug, titre, contenu, is_active, updated_at FROM rubriques WHERE slug = :slug LIMIT 1");
            $stmt->execute(['slug' => $slug]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            $stmt = $pdo->prepare("SELECT id, slug, titre, contenu, updated_at FROM rubriques WHERE slug = :slug LIMIT 1");
            $stmt->execute(['slug' => $slug]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $row['is_active'] = 1;
            }
        }

        return $row ?: null;
    }

    /**
     * Crée la rubrique si elle n'existe pas (avec du contenu par défaut), puis la retourne.
     * Retourne un tableau normalisé: ['slug'=>..., 'title'=>..., 'content'=>...]
     */
    public function ensure(string $slug, string $defaultTitle, string $defaultContent): array
    {
        $pdo = Database::createInstancePDO();
        if (!$pdo) {
            return ['slug' => $slug, 'title' => $defaultTitle, 'content' => $defaultContent];
        }

        $row = $this->findBySlug($slug);

        if (!$row) {
            // Sécurise les inserts si la BDD n'est pas en utf8mb4
            $safeTitle = $this->strip4ByteChars($defaultTitle);
            $safeContent = $this->strip4ByteChars($defaultContent);

            try {
                $stmt = $pdo->prepare("INSERT INTO rubriques (slug, titre, contenu, is_active) VALUES (:slug, :titre, :contenu, 1)");
                $stmt->execute([
                    'slug' => $slug,
                    'titre' => $safeTitle,
                    'contenu' => $safeContent
                ]);
            } catch (\Throwable $e) {
                // Compat: BDD sans is_active
                $stmt = $pdo->prepare("INSERT INTO rubriques (slug, titre, contenu) VALUES (:slug, :titre, :contenu)");
                $stmt->execute([
                    'slug' => $slug,
                    'titre' => $safeTitle,
                    'contenu' => $safeContent
                ]);
            }

            return ['slug' => $slug, 'title' => $safeTitle, 'content' => $safeContent, 'active' => true];
        }

        return [
            'slug' => $slug,
            'title' => (string)$row['titre'],
            'content' => (string)$row['contenu'],
            'active' => ((int)($row['is_active'] ?? 1)) === 1
        ];
    }

    /**
     * Met à jour une rubrique (création si inexistante).
     */
    public function upsertBySlug(string $slug, string $title, string $content): void
    {
        $pdo = Database::createInstancePDO();
        if (!$pdo) return;

        // Sécurise les updates/inserts si la BDD n'est pas en utf8mb4
        $title = $this->strip4ByteChars($title);
        $content = $this->strip4ByteChars($content);

        $row = $this->findBySlug($slug);
        if ($row) {
            $stmt = $pdo->prepare("UPDATE rubriques SET titre=:titre, contenu=:contenu, updated_at=NOW() WHERE slug=:slug");
            $stmt->execute(['slug' => $slug, 'titre' => $title, 'contenu' => $content]);
            return;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO rubriques (slug, titre, contenu, is_active) VALUES (:slug, :titre, :contenu, 1)");
            $stmt->execute(['slug' => $slug, 'titre' => $title, 'contenu' => $content]);
        } catch (\Throwable $e) {
            $stmt = $pdo->prepare("INSERT INTO rubriques (slug, titre, contenu) VALUES (:slug, :titre, :contenu)");
            $stmt->execute(['slug' => $slug, 'titre' => $title, 'contenu' => $content]);
        }
    }

    /**
     * Liste toutes les rubriques (optionnel).
     */
    public function listAll(): array
    {
        $pdo = Database::createInstancePDO();
        if (!$pdo) return [];

        try {
            $stmt = $pdo->query("SELECT id, slug, titre, is_active, updated_at FROM rubriques ORDER BY slug ASC");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (\Throwable $e) {
            $stmt = $pdo->query("SELECT id, slug, titre, updated_at FROM rubriques ORDER BY slug ASC");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            foreach ($rows as &$r) {
                $r['is_active'] = 1;
            }
        }
        return $rows;
    }

    /**
     * Crée une rubrique (active par défaut)
     */
    public function create(string $slug, string $title, string $content): void
    {
        $pdo = Database::createInstancePDO();
        if (!$pdo) return;

        $title = $this->strip4ByteChars($title);
        $content = $this->strip4ByteChars($content);

        try {
            $stmt = $pdo->prepare("INSERT INTO rubriques (slug, titre, contenu, is_active) VALUES (:slug, :titre, :contenu, 1)");
            $stmt->execute(['slug' => $slug, 'titre' => $title, 'contenu' => $content]);
        } catch (\Throwable $e) {
            $stmt = $pdo->prepare("INSERT INTO rubriques (slug, titre, contenu) VALUES (:slug, :titre, :contenu)");
            $stmt->execute(['slug' => $slug, 'titre' => $title, 'contenu' => $content]);
        }
    }

    /**
     * Active / désactive une rubrique.
     */
    public function setActive(string $slug, bool $active): void
    {
        $pdo = Database::createInstancePDO();
        if (!$pdo) return;

        try {
            $stmt = $pdo->prepare("UPDATE rubriques SET is_active=:a, updated_at=NOW() WHERE slug=:slug");
            $stmt->execute(['slug' => $slug, 'a' => $active ? 1 : 0]);
        } catch (\Throwable $e) {
            // Compat: BDD sans is_active => pas de masquage possible
        }
    }
}
