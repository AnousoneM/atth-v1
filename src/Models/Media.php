<?php

namespace App\Models;

use PDO;

class Media
{
    private PDO $pdo;

    public function __construct()
    {
        $pdo = Database::createInstancePDO();
        if ($pdo === null) {
            throw new \RuntimeException('Connexion BDD impossible.');
        }
        $this->pdo = $pdo;
    }

    /**
     * Liste toutes les photos de galerie (page) (admin)
     * @return array<int, array<string, mixed>>
     */
    public function listAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, page, rubrique_slug, filename, original_name, alt, created_at '
            . 'FROM media WHERE rubrique_slug IS NULL ORDER BY created_at DESC'
        );
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    /**
     * Liste les photos d'une page (front)
     */
    public function listByPage(string $page, int $limit = 30): array
    {
        // IMPORTANT : on ne mélange pas la galerie "page" avec les photos attachées aux rubriques
        $stmt = $this->pdo->prepare(
            'SELECT id, page, rubrique_slug, filename, original_name, alt, created_at '
            . 'FROM media WHERE page = :page AND rubrique_slug IS NULL ORDER BY created_at DESC LIMIT :lim'
        );
        $stmt->bindValue(':page', $page);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Liste les photos attachées à une rubrique (par slug)
     */
    public function listByRubrique(string $slug, int $limit = 30): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, page, rubrique_slug, filename, original_name, alt, created_at '
            . 'FROM media WHERE rubrique_slug = :slug ORDER BY created_at DESC LIMIT :lim'
        );
        $stmt->bindValue(':slug', $slug);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, page, rubrique_slug, filename, original_name, alt, created_at FROM media WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(string $page, string $filename, string $originalName, string $alt): void
    {
        // Protection rapide contre les emojis si la BDD n'est pas en utf8mb4
        $page = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $page) ?? $page;
        $alt = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $alt) ?? $alt;
        $originalName = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $originalName) ?? $originalName;

        $stmt = $this->pdo->prepare(
            'INSERT INTO media (page, rubrique_slug, filename, original_name, alt) '
            . 'VALUES (:page, NULL, :filename, :original_name, :alt)'
        );
        $stmt->execute([
            ':page' => $page,
            ':filename' => $filename,
            ':original_name' => $originalName,
            ':alt' => $alt,
        ]);
    }

    /**
     * Ajoute une photo attachée à une rubrique (CMS)
     */
    public function createForRubrique(string $page, string $rubriqueSlug, string $filename, string $originalName, string $alt): void
    {
        // Protection rapide contre les emojis si la BDD n'est pas en utf8mb4
        $page = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $page) ?? $page;
        $rubriqueSlug = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $rubriqueSlug) ?? $rubriqueSlug;
        $alt = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $alt) ?? $alt;
        $originalName = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $originalName) ?? $originalName;

        $stmt = $this->pdo->prepare(
            'INSERT INTO media (page, rubrique_slug, filename, original_name, alt) '
            . 'VALUES (:page, :rubrique_slug, :filename, :original_name, :alt)'
        );
        $stmt->execute([
            ':page' => $page,
            ':rubrique_slug' => $rubriqueSlug,
            ':filename' => $filename,
            ':original_name' => $originalName,
            ':alt' => $alt,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM media WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }
}
