<nav class="navbar navbar-expand-lg navbar-dark atth-navbar mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php?url=home">
            ATTH
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link <?= ($_GET['url'] ?? 'home') === 'home' ? 'active' : '' ?>" href="index.php?url=home">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($_GET['url'] ?? '') === 'entrainement' ? 'active' : '' ?>" href="index.php?url=entrainement">Entraînements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($_GET['url'] ?? '') === 'ping_vr' ? 'active' : '' ?>" href="index.php?url=ping_vr">Ping VR</a>
                </li>

                <?php
                $isAdmin = !empty($_SESSION['user']) && (strtolower(trim((string)($_SESSION['user']['role'] ?? ''))) === 'admin');
                ?>
                <?php if ($isAdmin): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($_GET['url'] ?? '') === 'admin_rubriques' ? 'active' : '' ?>" href="index.php?url=admin_rubriques">Admin</a>
                    </li>
                <?php endif; ?>

                <li class="nav-item ms-lg-3">
                    <?php if (isset($_SESSION['user'])): ?>
                        <?php
                        $displayName = trim(($_SESSION['user']['firstname'] ?? '') . ' ' . ($_SESSION['user']['lastname'] ?? ''));
                        if ($displayName === '') {
                            $displayName = $_SESSION['user']['email'] ?? 'Profil';
                        }
                        ?>
                        <a href="index.php?url=profil" class="btn btn-outline-light me-2">
                            <i class="bi bi-person-fill"></i> <?= htmlspecialchars($displayName) ?>
                        </a>
                        <a href="index.php?url=logout" class="btn btn-light">
                            <i class="bi bi-box-arrow-right"></i> Déconnexion
                        </a>
                    <?php else: ?>
                        <a href="index.php?url=login" class="btn btn-outline-light me-2">Connexion</a>
                        <a href="index.php?url=register" class="btn btn-light">Inscription</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>
