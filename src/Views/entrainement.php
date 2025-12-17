<?php
$title = "Planning des Entraînements – Club ATTH";

$entrainements = [
    "Lundi" => [
        ["section" => "Pro", "heure" => "9h00 – 11h30", "coach" => "Yann"],
        ["section" => "Loisirs jeunes", "heure" => "16h30 – 18h30", "coach" => "Manon & Alicia"],
        ["section" => "Pro", "heure" => "—", "coach" => "Yann"],
        ["section" => "Intense jeunes", "heure" => "—", "coach" => "Adrien"],
        ["section" => "Loisirs adultes", "heure" => "(libre)", "coach" => ""],
        ["section" => "Loisirs départementaux", "heure" => "19h00 – 20h30", "coach" => "Adrien"],
    ],
    "Mardi" => [
        ["section" => "Pro", "heure" => "9h00 – 11h30", "coach" => "Yann"],
        ["section" => "Loisirs retraités", "heure" => "14h00 – 16h00", "coach" => ""],
        ["section" => "Alzheimer", "heure" => "14h15 – 16h15", "coach" => "Thibault"],
        ["section" => "Loisirs jeunes + Intense jeunes", "heure" => "16h30 – 18h30", "coach" => "Yann + Adrien"],
        ["section" => "Pro", "heure" => "18h30 – 20h30", "coach" => "Yann"],
        ["section" => "Régionaux", "heure" => "—", "coach" => "Manon"],
    ],
    "Mercredi" => [
        ["section" => "Pro", "heure" => "9h00 – 11h30", "coach" => "Yann"],
        ["section" => "Intense jeunes", "heure" => "9h00 – 11h30", "coach" => "Adrien"],
        ["section" => "Loisirs jeunes", "heure" => "14h00 – 15h30", "coach" => "Manon & Alicia"],
        ["section" => "Intense jeunes + Pro", "heure" => "15h30 – 17h30", "coach" => "Adrien + Yann"],
        ["section" => "Loisirs adultes", "heure" => "17h30 – 19h30", "coach" => "Martine"],
        ["section" => "Loisirs / Départementaux + Université", "heure" => "19h30 – 21h00", "coach" => "Ilian + Adrien"],
    ],
    "Jeudi" => [
        ["section" => "Pro", "heure" => "9h00 – 11h30", "coach" => "Yann"],
        ["section" => "Entreprise", "heure" => "12h00 – 13h30", "coach" => "Philippe"],
        ["section" => "Intense jeunes", "heure" => "16h30 – 18h00", "coach" => "Yann"],
        ["section" => "Loisirs jeunes", "heure" => "16h30 – 18h30", "coach" => "Manon & Alicia"],
        ["section" => "Pro", "heure" => "18h30 – 20h30", "coach" => "Yann"],
        ["section" => "Régionaux", "heure" => "—", "coach" => "Adrien"],
    ],
    "Vendredi" => [
        ["section" => "Pro", "heure" => "9h00 – 11h30", "coach" => "Yann"],
        ["section" => "Alzheimer", "heure" => "14h15 – 16h15", "coach" => "Thibault"],
        ["section" => "Loisirs adultes", "heure" => "16h30 – 18h30", "coach" => "libre"],
        ["section" => "Pro", "heure" => "18h00 – 20h00", "coach" => "Yann"],
        ["section" => "Tournoi loisirs", "heure" => "—", "coach" => "Philippe & Didier"],
        ["section" => "Féminines compétition", "heure" => "18h30 – 20h00", "coach" => "Manon & Alicia"],
    ],
    "Samedi" => [
        ["section" => "Loisirs féminines", "heure" => "11h30 – 12h30", "coach" => "Adrien"],
    ],
    "Dimanche" => [
        ["section" => "Créneau libre", "heure" => "10h00 – 13h00", "coach" => "(hors compétitions)"],
    ],
];

function class_for_section(string $section): string
{
    $s = mb_strtolower($section);
    if (str_contains($s, 'pro')) return 'pro';
    if (str_contains($s, 'alzheimer')) return 'alzheimer';
    if (str_contains($s, 'entreprise')) return 'entreprise';
    if (str_contains($s, 'région') || str_contains($s, 'region')) return 'regionaux';
    if (str_contains($s, 'jeune') || str_contains($s, 'intense')) return 'jeunes';
    if (str_contains($s, 'libre')) return 'libre';
    return 'loisirs';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">

    <style>
        body {
            background: #f7f8fa;
            font-family: "Segoe UI", sans-serif;
        }

        .container {
            max-width: 1100px;
            margin-top: 90px;
        }

        .card {
            border-radius: 16px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
        }

        h2 {
            margin-bottom: 18px;
            text-align: center;
        }

        /* Entêtes jours (couleurs) */
        th {
            color: #fff;
            text-transform: uppercase;
            font-size: .85rem;
        }

        thead th:nth-child(1) {
            background: #0d6efd;
        }

        thead th:nth-child(2) {
            background: #198754;
        }

        thead th:nth-child(3) {
            background: #6f42c1;
        }

        thead th:nth-child(4) {
            background: #fd7e14;
        }

        thead th:nth-child(5) {
            background: #dc3545;
        }

        thead th:nth-child(6) {
            background: #20c997;
        }

        thead th:nth-child(7) {
            background: #0dcaf0;
        }

        /* Cellules */
        tbody td {
            vertical-align: top;
            min-width: 160px;
            background: #fff;
        }

        tbody td:nth-child(odd) {
            background: #f8f9fb;
        }

        /* Bloc séance */
        .entrainement {
            border-radius: 10px;
            padding: 8px 10px;
            margin: 8px 0;
            font-weight: 600;
            text-align: left;
            border-left: 6px solid #adb5bd;
        }

        .entrainement small {
            display: block;
            font-weight: 500;
        }

        /* Couleurs par type */
        .entrainement.pro {
            background: #e7f1ff;
            color: #0b3d91;
            border-left-color: #0d6efd;
        }

        .entrainement.jeunes {
            background: #fff3cd;
            color: #7a5b00;
            border-left-color: #ffc107;
        }

        .entrainement.loisirs {
            background: #eaf7ea;
            color: #0f5132;
            border-left-color: #198754;
        }

        .entrainement.regionaux {
            background: #f3e8ff;
            color: #4a1d96;
            border-left-color: #6f42c1;
        }

        .entrainement.alzheimer {
            background: #ffe3e3;
            color: #842029;
            border-left-color: #dc3545;
        }

        .entrainement.entreprise {
            background: #e3f2fd;
            color: #0c5460;
            border-left-color: #0dcaf0;
        }

        .entrainement.libre {
            background: #f1f3f5;
            color: #495057;
            border-left-color: #adb5bd;
        }

        /* Pas d'entraînement */
        .no-training {
            display: inline-block;
            padding: 8px 10px;
            border-radius: 10px;
            background: #f1f3f5;
            color: #6c757d;
            font-style: italic;
        }
    </style>
</head>

<body>

    <?php require __DIR__ . '/templates/navbar.php'; ?>

    <div class="container">
        <div class="card p-4">
            <h2>Planning hebdomadaire des entraînements</h2>

            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle mb-0">
                    <thead>
                        <tr>
                            <?php foreach ($entrainements as $jour => $_): ?>
                                <th><?= htmlspecialchars($jour) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php foreach ($entrainements as $jour => $seances): ?>
                                <td>
                                    <?php if (!empty($seances)): ?>
                                        <?php foreach ($seances as $s): ?>
                                            <?php $cls = class_for_section($s["section"]); ?>
                                            <div class="entrainement <?= htmlspecialchars($cls) ?>">
                                                <?= htmlspecialchars($s["section"]) ?>
                                                <small><?= htmlspecialchars($s["heure"]) ?></small>
                                                <?php if (!empty($s["coach"])): ?>
                                                    <small>Coach : <?= htmlspecialchars($s["coach"]) ?></small>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="no-training">Pas d’entraînement</span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p class="text-center text-muted mt-3 mb-0">
                Planning fixe – valable toute l’année (hors vacances scolaires)
            </p>
        </div>
    </div>

</body>

</html>