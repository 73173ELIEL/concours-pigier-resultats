<?php
/**
 * Point d'entrée commun : session sécurisée, configuration, base de données
 * et fonctions utilitaires. À inclure en tout début de chaque page.
 */

declare(strict_types=1);

ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Lax');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config = require __DIR__ . '/../config.php';

require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
