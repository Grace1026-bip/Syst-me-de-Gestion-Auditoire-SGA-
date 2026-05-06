<?php

function lire_json($chemin_fichier)
{
    if (!file_exists($chemin_fichier)) {
        throw new Exception("Fichier introuvable : " . $chemin_fichier);
    }

    $contenu = file_get_contents($chemin_fichier);

    if ($contenu === false) {
        throw new Exception("Impossible de lire : " . $chemin_fichier);
    }

    $data = json_decode($contenu, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception(
            "Erreur JSON dans $chemin_fichier : " . json_last_error_msg()
        );
    }

    return $data;
}


function charger_salles($chemin_fichier)
{
    return lire_json($chemin_fichier);
}


function charger_promotions($chemin_fichier)
{
    return lire_json($chemin_fichier);
}


function charger_cours($chemin_fichier)
{
    return lire_json($chemin_fichier);
}


function charger_options($chemin_fichier)
{
    return lire_json($chemin_fichier);
}


function charger_planning($chemin_fichier)
{
    return lire_json($chemin_fichier);
}