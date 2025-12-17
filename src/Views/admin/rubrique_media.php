<?php
// Variables attendues: $slug, $redirect, $photos, $errors, $success, $csrfToken
$slug = $slug ?? '';
$redirect = $redirect ?? 'home';
$photos = $photos ?? [];
$errors = $errors ?? [];
$success = $success ?? null;
$csrfToken = $csrfToken ?? (string)($_SESSION['csrf_token'] ?? '');

$pageLabel = [
    'home' => 'Accueil',
    'entrainement' => 'Entraînements',
    'ping_vr' => 'Ping VR',
    'profil' => 'Profil',
];

$redirectLabel = $pageLabel[$redirect] ?? $redirect;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATTH – Photos de rubrique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .thumb{width:100%;height:160px;object-fit:cover;border-radius:14px;}
        code.slug{background:#f1f3f5;padding:.1rem .35rem;border-radius:.4rem;}
    </style>
</head>
<body>
<?php require __DIR__ . '/../templates/navbar.php'; ?>

<div class="container">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
            <h1 class="h3 mb-1">Photos de la rubrique</h1>
            <div class="text-muted small">Rubrique: <code class="slug"><?= htmlspecialchars($slug) ?></code> — Page: <b><?= htmlspecialchars($redirectLabel) ?></b></div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="index.php?url=admin_rubriques"><i class="bi bi-pencil-square"></i> Rubriques</a>
            <a class="btn btn-outline-secondary" href="index.php?url=<?= htmlspecialchars($redirect) ?>">Retour</a>
        </div>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success rounded-4"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger rounded-4">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Ajouter des photos à cette rubrique</h2>
            <form method="post" enctype="multipart/form-data" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="col-12 col-md-6">
                    <label class="form-label">Photo(s)</label>
                    <input class="form-control" type="file" name="photo[]" accept="image/*" multiple required>
                    <div class="form-text">Formats: jpg, png, webp, gif — max 6 Mo par image.</div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Texte alternatif (alt)</label>
                    <input class="form-control" type="text" name="alt" placeholder="Ex: Tournoi, entraînement, événement...">
                    <div class="form-text">Si vide, on utilise le nom du fichier.</div>
                </div>

                <div class="col-12">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-upload"></i> Ajouter
                    </button>
                    <a class="btn btn-link" href="index.php?url=admin_rubrique_media&slug=<?= urlencode($slug) ?>&redirect=<?= urlencode($redirect) ?>">Actualiser</a>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-2">
        <h2 class="h5 mb-0">Photos existantes</h2>
        <span class="text-muted small"><?= count($photos) ?> photo(s)</span>
    </div>

    <div class="row g-3">
        <?php foreach ($photos as $p): ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card shadow-sm rounded-4 h-100">
                    <div class="card-body p-3">
                        <img class="thumb" src="/uploads/<?= htmlspecialchars($p['filename']) ?>" alt="<?= htmlspecialchars($p['alt'] ?? '') ?>">
                        <div class="mt-3">
                            <div class="small text-muted">Ajout: <?= htmlspecialchars($p['created_at'] ?? '') ?></div>
                            <div class="mt-2">
                                <div class="fw-semibold">Alt</div>
                                <div class="text-muted small"><?= htmlspecialchars($p['alt'] ?? '') ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0 p-3">
                        <form method="post" action="index.php?url=admin_rubrique_media_delete" onsubmit="return confirm('Supprimer cette photo ?');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <input type="hidden" name="slug" value="<?= htmlspecialchars($slug) ?>">
                            <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
                            <button class="btn btn-outline-danger btn-sm" type="submit">
                                <i class="bi bi-trash"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($photos)): ?>
            <div class="col-12">
                <div class="alert alert-light border rounded-4">Aucune photo pour cette rubrique. Ajoute-en avec le formulaire ci-dessus.</div>
            </div>
        <?php endif; ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
