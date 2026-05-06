<?php
/*
|--------------------------------------------------------------------------
| Vérifie si une salle est libre
|--------------------------------------------------------------------------
*/
function salle_disponible($planning, $id_salle, $creneau)
{
    foreach ($planning as $affectation) {
        if (
            $affectation['salle'] === $id_salle &&
            $affectation['jour'] === $creneau['jour'] &&
            $affectation['debut'] === $creneau['debut'] &&
            $affectation['fin'] === $creneau['fin']
        ) {
            return false;
        }
    }

    return true;
}
/*
|--------------------------------------------------------------------------
| Vérifie capacité
|--------------------------------------------------------------------------
*/
function capacite_suffisante($salles, $id_salle, $effectif)
{
    foreach ($salles as $salle) {
        if ($salle['id'] === $id_salle) {
            return $effectif <= $salle['capacite'];
        }
    }
    return false;
}
/*
|--------------------------------------------------------------------------
| Vérifie si groupe libre
|--------------------------------------------------------------------------
*/
function creneau_libre_groupe($planning, $id_groupe, $creneau)
{
    foreach ($planning as $affectation) {
        if (
            $affectation['groupe'] === $id_groupe &&
            $affectation['jour'] === $creneau['jour'] &&
            $affectation['debut'] === $creneau['debut'] &&
            $affectation['fin'] === $creneau['fin']
        ) {
            return false;
        }
    }

    return true;
}
/*
|--------------------------------------------------------------------------
| Chercher effectif groupe
|--------------------------------------------------------------------------
*/
function obtenir_effectif_groupe($groupe, $promotions, $options)
{
    foreach ($promotions as $promotion) {
        if ($promotion['id'] === $groupe) {
            return $promotion['effectif'];
        }
    }
    foreach ($options as $option) {
        if ($option['id'] === $groupe) {
            return $option['effectif'];
        }
    }
    return 0;
}