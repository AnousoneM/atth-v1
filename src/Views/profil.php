<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: index.php?url=login");
    exit;
}

$user = $_SESSION['user'];

// Normaliser le rôle (sécurité/affichage)
$role = strtolower(trim((string)($user['role'] ?? 'user')));
$user['role'] = $role !== '' ? $role : 'user';

// Nom d'affichage
$displayName = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));
if ($displayName === '') {
    $displayName = $user['username'] ?? 'Utilisateur';
}

$currentUrl = $_GET['url'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATTH – Profil</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        :root { --atth-blue:#2E80EF; }
        body { background:#f5f7fb; }

        .navbar { background:var(--atth-blue)!important; }
        .navbar .navbar-brand, .navbar .nav-link { color:white!important; font-weight:500; }
        .navbar .nav-link.active { text-decoration: underline; text-underline-offset: 6px; }

        .hero {
            background:white;
            border-radius:18px;
            padding:2.25rem 1.75rem;
            margin-top:1.75rem;
            box-shadow:0 4px 15px rgba(0,0,0,.08);
        }
        .hero h1 { color:var(--atth-blue); font-weight:700; }
        .info-card {
            background:white;
            border-radius:16px;
            box-shadow:0 3px 12px rgba(0,0,0,0.06);
        }
        .avatar {
            width:88px; height:88px; border-radius:50%;
            border:4px solid rgba(46,128,239,.18);
        }
        .btn-atth { background:var(--atth-blue); border-color:var(--atth-blue); }
        .btn-atth:hover { filter:brightness(.95); }
    </style>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?url=home">ATTH</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navATTH"
                aria-controls="navATTH" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navATTH">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $currentUrl === 'home' ? 'active' : '' ?>" href="index.php?url=home">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentUrl === 'entrainement' ? 'active' : '' ?>" href="index.php?url=entrainement">Entraînements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentUrl === 'ping_vr' ? 'active' : '' ?>" href="index.php?url=ping_vr">Ping VR</a>
                </li>
            </ul>

            <div class="d-flex gap-2 align-items-center">
                <span class="text-white-50 small d-none d-lg-inline">Connecté en tant que</span>
                <span class="text-white fw-semibold"><?= htmlspecialchars($displayName) ?></span>
                <a href="index.php?url=logout" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <section class="hero text-center">
        <img class="avatar mb-3"
             src="https://ui-avatars.com/api/?name=<?= urlencode($displayName) ?>&background=2E80EF&color=ffffff&size=176"
             alt="Avatar">
        <h1 class="mb-2">Mon profil</h1>
        <p class="text-muted mb-0">Bienvenue sur votre espace ATTH.</p>
        <div class="mt-3">
            <a href="index.php?url=logout" class="btn btn-danger fw-semibold">
                <i class="bi bi-box-arrow-right"></i> Se déconnecter
            </a>
        </div>
    </section>

    <div class="info-card mt-4 p-4">
        <h4 class="mb-3" style="color:var(--atth-blue); font-weight:700;">
            <i class="bi bi-person-badge"></i> Mes informations
        </h4>

        <div class="list-group list-group-flush">
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <span><b>Prénom</b></span>
                <span><?= htmlspecialchars($user['firstname'] ?? '-') ?></span>
            </div>
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <span><b>Nom</b></span>
                <span><?= htmlspecialchars($user['lastname'] ?? '-') ?></span>
            </div>
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <span><b>Email</b></span>
                <span><?= htmlspecialchars($user['email'] ?? '-') ?></span>
            </div>
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <span><b>Inscription</b></span>
                <span><?= htmlspecialchars($user['inscription'] ?? '-') ?></span>
            </div>

            <div class="list-group-item d-flex justify-content-between align-items-center">
                <span><b>Rôle</b></span>
                <span><?= htmlspecialchars($user['role'] ?? 'user') ?></span>
            </div>
        </div>

        <?php if (($user['role'] ?? 'user') === 'admin'): ?>
            <div class="mt-4">
                <a class="btn btn-atth" href="index.php?url=admin_rubriques">
                    <i class="bi bi-pencil-square"></i> Gérer les rubriques
                </a>
                <a class="btn btn-outline-primary ms-2" href="index.php?url=admin_media">
                    <i class="bi bi-image"></i> Gérer les photos
                </a>
            </div>
        <?php endif; ?>

        <div class="mt-3 small text-muted">
            Astuce : si tu veux personnaliser davantage ton espace ATTH, dis-moi ce que tu veux afficher ici (QR code, abonnement, matchs, etc.).
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
