<?php

require_once '../config.php';
require_once FUNCTIONS_PATH . 'loader.php';

$planning = charger_planning(DATA_PATH . 'planning.json');

$jour = $_GET['jour'] ?? '';
$groupe = $_GET['groupe'] ?? '';
$salle = $_GET['salle'] ?? '';
$search = $_GET['search'] ?? '';

$planningFiltre = array_filter($planning, function($p) use ($jour, $groupe, $salle, $search){

    if ($jour && $p['jour'] != $jour) return false;
    if ($groupe && $p['groupe'] != $groupe) return false;
    if ($salle && $p['salle'] != $salle) return false;

    if (
        $search &&
        stripos($p['cours'], $search) === false &&
        stripos($p['groupe'], $search) === false &&
        stripos($p['salle'], $search) === false
    ) {
        return false;
    }

    return true;
});

include 'layout.php';
?>

<div class="topbar">
    <div>
        <h1>Planning</h1>
        <p>Gestion des séances planifiées</p>
    </div>
</div>

<div class="card">

    <form method="GET" style="display:grid;grid-template-columns:repeat(4,1fr);gap:15px;margin-bottom:20px;">

        <select name="jour" class="search">
            <option value="">Tous les jours</option>
            <option>Lundi</option>
            <option>Mardi</option>
            <option>Mercredi</option>
            <option>Jeudi</option>
            <option>Vendredi</option>
        </select>

        <input
            type="text"
            name="groupe"
            class="search"
            placeholder="Filtrer groupe"
            value="<?= htmlspecialchars($groupe) ?>"
        >

        <input
            type="text"
            name="salle"
            class="search"
            placeholder="Filtrer salle"
            value="<?= htmlspecialchars($salle) ?>"
        >

        <input
            type="text"
            name="search"
            class="search"
            placeholder="Recherche..."
            value="<?= htmlspecialchars($search) ?>"
        >

    </form>

    <h3><?= count($planningFiltre) ?> séance(s)</h3>

    <table>
        <tr>
            <th>Jour</th>
            <th>Horaire</th>
            <th>Salle</th>
            <th>Cours</th>
            <th>Groupe</th>
            <th>Effectif</th>
            <th>Statut</th>
        </tr>

        <?php foreach($planningFiltre as $p): ?>
        <tr>
            <td><?= $p['jour'] ?></td>
            <td><?= $p['debut'] ?> - <?= $p['fin'] ?></td>
            <td><?= $p['salle'] ?></td>
            <td><?= $p['cours'] ?></td>
            <td><?= $p['groupe'] ?></td>
            <td><?= $p['effectif'] ?></td>
            <td>
                <span class="badge badge-green">Confirmé</span>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>

<?php include 'footer.php'; ?>