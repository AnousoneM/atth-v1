<?php
// Variables attendues: $rubriques (liste), $csrfToken

$err = (string)($_GET['err'] ?? '');
$ok = (string)($_GET['ok'] ?? '');

function guess_redirect_for_slug(string $slug): string
{
    if (str_starts_with($slug, 'entrainement_')) return 'entrainement';
    if (str_starts_with($slug, 'pingvr_')) return 'ping_vr';
    if (str_starts_with($slug, 'home_')) return 'home';
    return 'home';
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATTH – Admin Rubriques</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/../templates/navbar.php'; ?>

<div class="container" style="max-width: 1100px;">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <h1 class="h3 mb-0">Gestion des rubriques</h1>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="index.php?url=admin_media"><i class="bi bi-images"></i> Photos (galerie pages)</a>
            <a class="btn btn-outline-secondary" href="index.php?url=home">Retour</a>
        </div>
    </div>

    <?php if ($ok === 'created'): ?>
        <div class="alert alert-success rounded-4">Rubrique créée.</div>
    <?php endif; ?>
    <?php if ($err === 'slug'): ?>
        <div class="alert alert-danger rounded-4">Slug invalide (utilise uniquement lettres/chiffres/_/-).</div>
    <?php elseif ($err === 'title'): ?>
        <div class="alert alert-danger rounded-4">Le titre est obligatoire.</div>
    <?php elseif ($err === 'create'): ?>
        <div class="alert alert-danger rounded-4">Impossible de créer (slug déjà utilisé ?).</div>
    <?php endif; ?>

    <div class="card shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Ajouter une rubrique</h2>
            <form method="post" action="index.php?url=admin_rubrique_create" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                <div class="col-md-4">
                    <label class="form-label">Slug (unique)</label>
                    <input name="slug" class="form-control" placeholder="ex: home_about" required>
                    <div class="form-text">Astuce : préfixe par <code>home_</code> ou <code>pingvr_</code> si tu veux l’utiliser sur ces pages.</div>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Titre</label>
                    <input name="title" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Contenu (HTML autorisé)</label>
                    <textarea name="content" class="form-control" rows="5" required></textarea>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary"><i class="bi bi-plus-circle"></i> Créer</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                    <tr>
                        <th>Slug</th>
                        <th>Titre</th>
                        <th>Statut</th>
                        <th>Modifié</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rubriques as $r): ?>
                        <?php
                        $slug = (string)($r['slug'] ?? '');
                        $redirect = guess_redirect_for_slug($slug);
                        $active = ((int)($r['is_active'] ?? 1)) === 1;
                        ?>
                        <tr class="<?= !$active ? 'table-secondary' : '' ?>">
                            <td><code><?= htmlspecialchars($slug) ?></code></td>
                            <td><?= htmlspecialchars((string)($r['titre'] ?? '')) ?></td>
                            <td>
                                <?php if ($active): ?>
                                    <span class="badge text-bg-success">Actif</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Masqué</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars((string)($r['updated_at'] ?? '')) ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="index.php?url=admin_edit_rubrique&slug=<?= urlencode($slug) ?>&redirect=<?= urlencode($redirect) ?>">
                                    Modifier
                                </a>
                                <a class="btn btn-sm btn-outline-secondary" href="index.php?url=admin_rubrique_media&slug=<?= urlencode($slug) ?>&redirect=<?= urlencode($redirect) ?>">
                                    Photos
                                </a>

                                <form method="post" action="index.php?url=admin_rubrique_toggle" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                    <input type="hidden" name="slug" value="<?= htmlspecialchars($slug) ?>">
                                    <input type="hidden" name="active" value="<?= $active ? 0 : 1 ?>">
                                    <button type="submit" class="btn btn-sm <?= $active ? 'btn-outline-danger' : 'btn-outline-success' ?>"
                                            onclick="return confirm('<?= $active ? 'Masquer cette rubrique ?' : 'Afficher cette rubrique ?' ?>');">
                                        <?= $active ? 'Masquer' : 'Afficher' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rubriques)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Aucune rubrique pour l’instant.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
