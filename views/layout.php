<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGA Dashboard</title>

    <?php
    $isView = strpos($_SERVER['PHP_SELF'], '/views/') !== false;
    $base = $isView ? '../' : '';
    ?>

    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>

<div class="sidebar">

    <div class="logo">
        <h2>SGA</h2>
        <p>Système de Gestion Auditoire</p>
    </div>

    <a href="<?= $base ?>index.php">Dashboard</a>
    <a href="<?= $base ?>views/planning.php">Planning</a>
    <a href="<?= $base ?>views/salles.php">Salles</a>
    <a href="<?= $base ?>views/promotions.php">Promotions</a>
    <a href="<?= $base ?>views/cours.php">Cours</a>

</div>

<div class="main">