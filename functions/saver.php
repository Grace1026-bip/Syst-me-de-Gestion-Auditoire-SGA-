<?php

function sauvegarder_planning($planning, $chemin_fichier)
{
    $json = json_encode(
        $planning,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    file_put_contents($chemin_fichier, $json);
}