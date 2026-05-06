<?php

define('BASE_URL', '/SGA_TP/');
define('DATA_PATH', __DIR__ . '/data/');
define('FUNCTIONS_PATH', __DIR__ . '/functions/');
define('VIEWS_PATH', __DIR__ . '/views/');
define('LOGS_PATH', __DIR__ . '/logs/');

define('APP_NAME', 'SGA - Gestion des Auditoires');

/*
|--------------------------------------------------------------------------
| Créneaux disponibles
|--------------------------------------------------------------------------
*/
$CRENEAUX = [
    ['jour' => 'Lundi', 'debut' => '08:00', 'fin' => '12:00'],
    ['jour' => 'Lundi', 'debut' => '13:00', 'fin' => '17:00'],

    ['jour' => 'Mardi', 'debut' => '08:00', 'fin' => '12:00'],
    ['jour' => 'Mardi', 'debut' => '13:00', 'fin' => '17:00'],

    ['jour' => 'Mercredi', 'debut' => '08:00', 'fin' => '12:00'],
    ['jour' => 'Mercredi', 'debut' => '13:00', 'fin' => '17:00'],

    ['jour' => 'Jeudi', 'debut' => '08:00', 'fin' => '12:00'],
    ['jour' => 'Jeudi', 'debut' => '13:00', 'fin' => '17:00'],

    ['jour' => 'Vendredi', 'debut' => '08:00', 'fin' => '12:00'],
    ['jour' => 'Vendredi', 'debut' => '13:00', 'fin' => '17:00']
];