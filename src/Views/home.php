<?php
require __DIR__ . '/templates/cms.php';
$hero = cms_get('home_hero', 'Bienvenue à l’ATTH', '<p class="lead mb-0">Association de Tennis de Table — passion, performance et convivialité.</p>');
$about = cms_get('home_about', 'À propos de l’ATTH', '<p>Présente ton club ici : histoire, mission, valeurs, équipe…</p>');
$actions = cms_get('home_actions', 'Nos actions', '<ul><li>Entraînements encadrés</li><li>Événements</li><li>Sport santé</li></ul>');
$events = cms_get('home_events', 'Événements à ne pas rater', '<p>Ajoute ici les prochains événements.</p>');
$contact = cms_get('home_contact', 'Contactez-nous', '<p>Email : contact@atth.fr</p>');

$isAdmin = !empty($_SESSION['user']) && (strtolower(trim((string)($_SESSION['user']['role'] ?? ''))) === 'admin');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATTH – Accueil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">

    <style>
        .hero{
            background: linear-gradient(135deg, rgba(46,128,239,.12), rgba(46,128,239,.03));
            border-radius: 1.5rem;
        }
        .section-title{
            font-weight:700;
        }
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
                    <?= cms_edit_button('home_hero','home') ?>
                    <?= cms_toggle_button('home_hero','home', (bool)($hero['active'] ?? true)) ?>
                </div>
            </div>
            <?php if (!($hero['active'] ?? true) && $isAdmin): ?>
                <div class="small text-muted mt-2">Rubrique masquée (visible uniquement pour l’admin).</div>
            <?php endif; ?>
            <div class="mt-3"><?= $hero['content'] ?></div>
            <?= cms_media_block('home_hero','home') ?>
        </div>
    <?php endif; ?>

    <?php
    $gallery_page = 'home';
    $gallery_title = 'Photos du club';
    require __DIR__ . '/templates/gallery.php';
    ?>

    <?php if (($about['active'] ?? true) || $isAdmin): ?>
    <section class="mb-4 <?= !($about['active'] ?? true) ? 'opacity-75' : '' ?>">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h2 class="h4 section-title mb-0"><?= htmlspecialchars($about['title']) ?></h2>
            <div class="d-flex align-items-center">
                <?= cms_edit_button('home_about','home') ?>
                <?= cms_toggle_button('home_about','home', (bool)($about['active'] ?? true)) ?>
            </div>
        </div>
        <?php if (!($about['active'] ?? true) && $isAdmin): ?>
            <div class="small text-muted mt-2">Rubrique masquée (visible uniquement pour l’admin).</div>
        <?php endif; ?>
        <div class="card shadow-sm rounded-4 mt-3">
            <div class="card-body p-4">
                <?= $about['content'] ?>
            </div>
        </div>
        <?= cms_media_block('home_about','home') ?>
    </section>
    <?php endif; ?>

    <?php if (($actions['active'] ?? true) || $isAdmin): ?>
    <section class="mb-4 <?= !($actions['active'] ?? true) ? 'opacity-75' : '' ?>">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h2 class="h4 section-title mb-0"><?= htmlspecialchars($actions['title']) ?></h2>
            <div class="d-flex align-items-center">
                <?= cms_edit_button('home_actions','home') ?>
                <?= cms_toggle_button('home_actions','home', (bool)($actions['active'] ?? true)) ?>
            </div>
        </div>
        <?php if (!($actions['active'] ?? true) && $isAdmin): ?>
            <div class="small text-muted mt-2">Rubrique masquée (visible uniquement pour l’admin).</div>
        <?php endif; ?>
        <div class="card shadow-sm rounded-4 mt-3">
            <div class="card-body p-4">
                <?= $actions['content'] ?>
            </div>
        </div>
        <?= cms_media_block('home_actions','home') ?>
    </section>
    <?php endif; ?>

    <?php if (($events['active'] ?? true) || $isAdmin): ?>
    <section class="mb-4 <?= !($events['active'] ?? true) ? 'opacity-75' : '' ?>">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h2 class="h4 section-title mb-0"><?= htmlspecialchars($events['title']) ?></h2>
            <div class="d-flex align-items-center">
                <?= cms_edit_button('home_events','home') ?>
                <?= cms_toggle_button('home_events','home', (bool)($events['active'] ?? true)) ?>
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
        <?= cms_media_block('home_events','home') ?>
    </section>
    <?php endif; ?>

    <?php if (($contact['active'] ?? true) || $isAdmin): ?>
    <section class="mb-5 <?= !($contact['active'] ?? true) ? 'opacity-75' : '' ?>">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h2 class="h4 section-title mb-0"><?= htmlspecialchars($contact['title']) ?></h2>
            <div class="d-flex align-items-center">
                <?= cms_edit_button('home_contact','home') ?>
                <?= cms_toggle_button('home_contact','home', (bool)($contact['active'] ?? true)) ?>
            </div>
        </div>
        <?php if (!($contact['active'] ?? true) && $isAdmin): ?>
            <div class="small text-muted mt-2">Rubrique masquée (visible uniquement pour l’admin).</div>
        <?php endif; ?>
        <div class="card shadow-sm rounded-4 mt-3">
            <div class="card-body p-4">
                <?= $contact['content'] ?>
            </div>
        </div>
        <?= cms_media_block('home_contact','home') ?>
    </section>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
