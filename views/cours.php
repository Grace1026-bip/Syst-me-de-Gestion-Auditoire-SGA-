<?php
require_once '../config.php';
require_once FUNCTIONS_PATH . 'loader.php';

$cours = charger_cours(DATA_PATH . 'cours.json');

include 'layout.php';
?>

<div class="header">
    <h1>Cours</h1>
</div>

<div class="card">
    <table>
        <tr>
            <th>Code</th>
            <th>Intitulé</th>
            <th>Volume</th>
            <th>Groupe</th>
            <th>Type</th>
        </tr>

        <?php foreach ($cours as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= $c['intitule'] ?></td>
            <td><?= $c['volume_horaire'] ?>h</td>
            <td><?= $c['groupe'] ?></td>
            <td><?= $c['type'] ?></td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

<?php include 'footer.php'; ?>