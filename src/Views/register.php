<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription – ATTH</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        :root { --atth-blue: #2E80EF; }

        body { background: #f0f4ff; }

        .navbar { background-color: var(--atth-blue) !important; }
        .navbar-brand, .nav-link { color: #fff !important; font-weight: 500; }

        .auth-card{
            max-width: 520px;
            margin: 60px auto;
            background: #fff;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }
        .auth-card h2 { color: var(--atth-blue); font-weight: 600; }

        .btn-atth{
            background-color: var(--atth-blue) !important;
            border-color: var(--atth-blue) !important;
        }
        .btn-atth:hover{
            background-color: #1d6ad6 !important;
            border-color: #1d6ad6 !important;
        }
    </style>
</head>

<body>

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
                    <li class="nav-item"><a class="nav-link" href="index.php?url=login">Connexion</a></li>
                    <li class="nav-item"><a class="nav-link active" href="index.php?url=register">Inscription</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="auth-card">
        <h2 class="mb-4 text-center">Créer un compte</h2>

        <?php if (!empty($errors ?? [])): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="firstname" class="form-control" value="<?= htmlspecialchars($firstname ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="lastname" class="form-control" value="<?= htmlspecialchars($lastname ?? '') ?>" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email ?? '') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirmation</label>
                    <input type="password" name="confirm" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-atth w-100 mt-4">S'inscrire</button>

            <div class="text-center mt-3">
                <p class="mb-0">Déjà un compte ? <a href="index.php?url=login">Se connecter</a></p>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
