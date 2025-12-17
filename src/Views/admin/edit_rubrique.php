<?php
// Variables attendues: $rubrique (['slug','title','content']), $redirect, $errors
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATTH – Modifier une rubrique</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/../templates/navbar.php'; ?>

<div class="container">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h3 mb-0">Modifier la rubrique</h1>
        <a class="btn btn-outline-secondary" href="index.php?url=<?= htmlspecialchars($redirect) ?>">Retour</a>
    </div>

    <div class="card shadow-sm rounded-4">
        <div class="card-body p-4">
            <p class="mb-3">
                <span class="badge text-bg-primary">slug</span>
                <code><?= htmlspecialchars($rubrique['slug']) ?></code>
            </p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($rubrique['title']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contenu (HTML autorisé)</label>
                    <textarea name="content" class="form-control" rows="12"><?= htmlspecialchars($rubrique['content']) ?></textarea>
                    <div class="form-text">
                        Tu peux mettre du HTML (ex: &lt;p&gt;, &lt;strong&gt;, &lt;br&gt;…). Fais juste attention aux balises.
                    </div>
                </div>

                <button class="btn btn-primary">Enregistrer</button>
                <a class="btn btn-outline-secondary ms-2" href="index.php?url=<?= htmlspecialchars($redirect) ?>">Annuler</a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
