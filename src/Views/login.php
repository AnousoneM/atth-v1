<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion – ATTH</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        :root { --atth-blue: #2E80EF; }

        body { background: #f0f4ff; }

        /* NAVBAR */
        .navbar { background-color: var(--atth-blue) !important; }
        .navbar-brand, .nav-link { color: #fff !important; font-weight: 500; }

        /* CARD */
        .auth-card {
            max-width: 420px;
            margin: 60px auto;
            background: #fff;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }
        .auth-card h2 { color: var(--atth-blue); font-weight: 600; }

        .btn-atth {
            background-color: var(--atth-blue) !important;
            border-color: var(--atth-blue) !important;
        }
        .btn-atth:hover {
            background-color: #1d6ad6 !important;
            border-color: #1d6ad6 !important;
        }
    </style>
</head>

<body>

    <!-- NAVBAR ATTH -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php?url=home">ATTH</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div id="navbarNav" class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php?url=home">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?url=entrainement">Entraînements</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?url=ping-vr">Ping VR</a></li>

                    <?php if (isset($_SESSION['user'])): ?>
                        <li class="nav-item"><a class="nav-link" href="index.php?url=profil"><i class="bi bi-person-fill"></i> Profil</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?url=logout"><i class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link active" href="index.php?url=login">Connexion</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?url=register">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- FORM -->
    <div class="auth-card">
        <h2 class="mb-4 text-center">Se connecter</h2>

        <form method="post" action="">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Votre email" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Votre mot de passe" required>
            </div>

            <?php if (!empty($errors['connexion'] ?? '')): ?>
                <div class="alert alert-danger py-2 mb-3">
                    <?= htmlspecialchars($errors['connexion']) ?>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-atth w-100">Connexion</button>
        </form>

        <div class="text-center mt-3">
            <p class="mb-0">Pas encore de compte ? <a href="index.php?url=register">S'inscrire</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
