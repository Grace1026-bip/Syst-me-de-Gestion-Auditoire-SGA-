<?php

function generer_planning(
    $salles,
    $promotions,
    $cours,
    $options,
    $creneaux_disponibles
) {
    $planning = [];

    // Trier salles par capacité croissante
    usort($salles, function ($a, $b) {
        return $a['capacite'] <=> $b['capacite'];
    });

    // Mélanger les créneaux pour répartir la semaine
    shuffle($creneaux_disponibles);

    // Mélanger les cours pour éviter l’effet "tout Lundi"
    shuffle($cours);

    foreach ($cours as $cours_item) {

        $groupe = $cours_item['groupe'];

        $effectif = obtenir_effectif_groupe(
            $groupe,
            $promotions,
            $options
        );

        $affecte = false;

        foreach ($creneaux_disponibles as $creneau) {

            foreach ($salles as $salle) {

                if (
                    capacite_suffisante($salles, $salle['id'], $effectif)
                    &&
                    salle_disponible($planning, $salle['id'], $creneau)
                    &&
                    creneau_libre_groupe($planning, $groupe, $creneau)
                ) {

                    $planning[] = [
                        'jour' => $creneau['jour'],
                        'debut' => $creneau['debut'],
                        'fin' => $creneau['fin'],
                        'salle' => $salle['id'],
                        'cours_id' => $cours_item['id'],
                        'cours' => $cours_item['intitule'],
                        'groupe' => $groupe,
                        'effectif' => $effectif
                    ];

                    $affecte = true;
                    break;
                }
            }

            if ($affecte) {
                break;
            }
        }

        if (!$affecte) {
            throw new Exception(
                "Impossible de placer : " . $cours_item['intitule']
            );
        }
    }

    // Tri final propre
    $ordreJours = [
        'Lundi' => 1,
        'Mardi' => 2,
        'Mercredi' => 3,
        'Jeudi' => 4,
        'Vendredi' => 5
    ];

    usort($planning, function ($a, $b) use ($ordreJours) {

        if ($ordreJours[$a['jour']] == $ordreJours[$b['jour']]) {
            return strcmp($a['debut'], $b['debut']);
        }

        return $ordreJours[$a['jour']] <=> $ordreJours[$b['jour']];
    });

    return $planning;
}