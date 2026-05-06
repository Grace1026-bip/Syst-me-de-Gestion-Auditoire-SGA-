<?php
require_once '../config.php';
require_once FUNCTIONS_PATH . 'loader.php';

$promotions = charger_promotions(DATA_PATH . 'promotions.json');

include 'layout.php';
?>

<div class="header">
    <h1>Promotions</h1>
</div>

<div class="card">
    <table>
        <tr>
            <th>ID</th>
            <th>Libellé</th>
            <th>Effectif</th>
        </tr>

        <?php foreach ($promotions as $promotion): ?>
        <tr>
            <td><?= $promotion['id'] ?></td>
            <td><?= $promotion['libelle'] ?></td>
            <td><?= $promotion['effectif'] ?></td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

<?php include 'footer.php'; ?>