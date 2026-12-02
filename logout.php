<?php
require __DIR__ . '/includes/bootstrap.php';

// La déconnexion se fait en POST (avec jeton CSRF) pour éviter les déconnexions forcées par lien.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

redirect('index.php');
