<?php
require_once '../config.php';
require_once FUNCTIONS_PATH . 'loader.php';

$salles = charger_salles(DATA_PATH . 'salles.json');

include 'layout.php';
?>

<div class="header">
    <h1>Gestion des salles</h1>
</div>

<div class="card">
    <table>
        <tr>
            <th>ID</th>
            <th>Désignation</th>
            <th>Capacité</th>
        </tr>

        <?php foreach ($salles as $salle): ?>
        <tr>
            <td><?= $salle['id'] ?></td>
            <td><?= $salle['designation'] ?></td>
            <td><?= $salle['capacite'] ?> places</td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

<?php include 'footer.php'; ?>