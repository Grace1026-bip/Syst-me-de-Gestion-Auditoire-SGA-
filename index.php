<?php

require_once 'config.php';
require_once FUNCTIONS_PATH.'loader.php';

$salles = charger_salles(DATA_PATH.'salles.json');
$promotions = charger_promotions(DATA_PATH.'promotions.json');
$cours = charger_cours(DATA_PATH.'cours.json');
$options = charger_options(DATA_PATH.'options.json');
$planning = charger_planning(DATA_PATH.'planning.json');

include 'views/layout.php';
?>

<div class="topbar">
    <div>
        <h1>Dashboard</h1>
        <p>Bienvenue dans le système SGA</p>
    </div>

    <input class="search" placeholder="Rechercher...">
</div>

<div class="stats">
    <div class="stat-card">
        <div class="stat-title">Salles</div>
        <div class="stat-number"><?= count($salles) ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-title">Promotions</div>
        <div class="stat-number"><?= count($promotions) ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-title">Cours</div>
        <div class="stat-number"><?= count($cours) ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-title">Séances</div>
        <div class="stat-number"><?= count($planning) ?></div>
    </div>
</div>

<div class="card">
    <h3>Aperçu du planning</h3>

    <table>
        <tr>
            <th>Jour</th>
            <th>Horaire</th>
            <th>Salle</th>
            <th>Cours</th>
            <th>Groupe</th>
            <th>Type</th>
        </tr>

        <?php foreach($planning as $p): ?>
        <tr>
            <td><?= $p['jour'] ?></td>
            <td><?= $p['debut'] ?> - <?= $p['fin'] ?></td>
            <td><?= $p['salle'] ?></td>
            <td><?= $p['cours'] ?></td>
            <td><?= $p['groupe'] ?></td>
            <td>
                <span class="badge badge-blue">Planifié</span>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include 'views/footer.php'; ?>