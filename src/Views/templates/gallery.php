<?php
/**
 * Template Galerie
 *
 * Variables attendues:
 * - $gallery_page (string): 'home' | 'entrainement' | 'ping_vr' | ...
 * - $gallery_title (string): titre affiché
 */

$gallery_page = $gallery_page ?? 'home';
$gallery_title = $gallery_title ?? 'Galerie';

$isAdmin = !empty($_SESSION['user']) && (strtolower(trim((string)($_SESSION['user']['role'] ?? ''))) === 'admin');

$photos = [];
try {
    $m = new \App\Models\Media();
    $photos = $m->listByPage((string)$gallery_page, 24);
} catch (\Throwable $e) {
    $photos = [];
}
?>

<section class="mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h2 class="h4 section-title mb-0"><?= htmlspecialchars($gallery_title) ?></h2>
        <?php if ($isAdmin): ?>
            <a class="btn btn-sm btn-outline-primary" href="index.php?url=admin_media">
                <i class="bi bi-image"></i> Gérer les photos
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($photos)): ?>
        <div class="card shadow-sm rounded-4 mt-3">
            <div class="card-body p-4 text-muted">
                Aucune photo pour l’instant.
                <?php if ($isAdmin): ?>
                    <span>Ajoute-en via “Gérer les photos”.</span>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-3 mt-1">
            <?php foreach ($photos as $p): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="/uploads/<?= htmlspecialchars($p['filename']) ?>" target="_blank" class="text-decoration-none">
                        <div class="card shadow-sm rounded-4 h-100">
                            <img
                                src="/uploads/<?= htmlspecialchars($p['filename']) ?>"
                                alt="<?= htmlspecialchars($p['alt'] ?? '') ?>"
                                style="width:100%; height:150px; object-fit:cover; border-top-left-radius:1.5rem; border-top-right-radius:1.5rem;"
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
</section>
