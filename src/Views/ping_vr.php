<?php
require __DIR__ . '/templates/cms.php';

$hero = cms_get('pingvr_hero', 'Ping VR – Une nouvelle dimension du ping', '<p class="lead mb-0">Découvre le tennis de table en réalité virtuelle avec l’ATTH.</p>');
$what = cms_get('pingvr_what', 'Qu’est-ce que le Ping VR ?', '<p>Explique ici le concept, le matériel, et l’expérience.</p>');
$slots = cms_get('pingvr_slots', 'Créneaux disponibles', '<p>Indique ici les créneaux et comment réserver.</p>');
$events = cms_get('pingvr_events', 'Une attraction phare de nos événements', '<p>Décris comment le Ping VR est utilisé lors des événements du club.</p>');

$isAdmin = !empty($_SESSION['user']) && (strtolower(trim((string)($_SESSION['user']['role'] ?? ''))) === 'admin');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATTH – Ping VR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .hero{
            background: linear-gradient(135deg, rgba(46,128,239,.12), rgba(46,128,239,.03));
            border-radius: 1.5rem;
        }
        .section-title{ font-weight:700; }
    </style>
</head>
<body>
<?php require __DIR__ . '/templates/navbar.php'; ?>

<div class="container">
    <?php if (($hero['active'] ?? true) || $isAdmin): ?>
        <div class="p-4 p-md-5 hero mb-4 shadow-sm <?= !($hero['active'] ?? true) ? 'opacity-75' : '' ?>">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <h1 class="mb-0"><?= htmlspecialchars($hero['title']) ?></h1>
                <div class="d-flex align-items-center">
                    <?= cms_edit_button('pingvr_hero','ping_vr') ?>
                    <?= cms_toggle_button('pingvr_hero','ping_vr', (bool)($hero['active'] ?? true)) ?>
                </div>
            </div>
            <?php if (!($hero['active'] ?? true) && $isAdmin): ?>
                <div class="small text-muted mt-2">Rubrique masquée (visible uniquement pour l’admin).</div>
            <?php endif; ?>
            <div class="mt-3"><?= $hero['content'] ?></div>
            <?= cms_media_block('pingvr_hero','ping_vr') ?>
        </div>
    <?php endif; ?>

    <?php
    $gallery_page = 'ping_vr';
    $gallery_title = 'Photos Ping VR';
    require __DIR__ . '/templates/gallery.php';
    ?>

    <?php if (($what['active'] ?? true) || $isAdmin): ?>
    <section class="mb-4 <?= !($what['active'] ?? true) ? 'opacity-75' : '' ?>">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h2 class="h4 section-title mb-0"><?= htmlspecialchars($what['title']) ?></h2>
            <div class="d-flex align-items-center">
                <?= cms_edit_button('pingvr_what','ping_vr') ?>
                <?= cms_toggle_button('pingvr_what','ping_vr', (bool)($what['active'] ?? true)) ?>
            </div>
        </div>
        <?php if (!($what['active'] ?? true) && $isAdmin): ?>
            <div class="small text-muted mt-2">Rubrique masquée (visible uniquement pour l’admin).</div>
        <?php endif; ?>
        <div class="card shadow-sm rounded-4 mt-3">
            <div class="card-body p-4">
                <?= $what['content'] ?>
            </div>
        </div>
        <?= cms_media_block('pingvr_what','ping_vr') ?>
    </section>
    <?php endif; ?>

    <?php if (($slots['active'] ?? true) || $isAdmin): ?>
    <section class="mb-4 <?= !($slots['active'] ?? true) ? 'opacity-75' : '' ?>">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h2 class="h4 section-title mb-0"><?= htmlspecialchars($slots['title']) ?></h2>
            <div class="d-flex align-items-center">
                <?= cms_edit_button('pingvr_slots','ping_vr') ?>
                <?= cms_toggle_button('pingvr_slots','ping_vr', (bool)($slots['active'] ?? true)) ?>
            </div>
        </div>
        <?php if (!($slots['active'] ?? true) && $isAdmin): ?>
            <div class="small text-muted mt-2">Rubrique masquée (visible uniquement pour l’admin).</div>
        <?php endif; ?>
        <div class="card shadow-sm rounded-4 mt-3">
            <div class="card-body p-4">
                <?= $slots['content'] ?>
            </div>
        </div>
        <?= cms_media_block('pingvr_slots','ping_vr') ?>
    </section>
    <?php endif; ?>

    <?php if (($events['active'] ?? true) || $isAdmin): ?>
    <section class="mb-5 <?= !($events['active'] ?? true) ? 'opacity-75' : '' ?>">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h2 class="h4 section-title mb-0"><?= htmlspecialchars($events['title']) ?></h2>
            <div class="d-flex align-items-center">
                <?= cms_edit_button('pingvr_events','ping_vr') ?>
                <?= cms_toggle_button('pingvr_events','ping_vr', (bool)($events['active'] ?? true)) ?>
            </div>
        </div>
        <?php if (!($events['active'] ?? true) && $isAdmin): ?>
            <div class="small text-muted mt-2">Rubrique masquée (visible uniquement pour l’admin).</div>
        <?php endif; ?>
        <div class="card shadow-sm rounded-4 mt-3">
            <div class="card-body p-4">
                <?= $events['content'] ?>
            </div>
        </div>
        <?= cms_media_block('pingvr_events','ping_vr') ?>
    </section>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
