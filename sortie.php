<?php
// Démarrer la session pour pouvoir y accéder
session_start();

// Détruire toutes les variables de session
$_SESSION = array();

// Détruire la session elle-même
session_destroy();

// Rediriger vers la page de connexion (index.php ou premierepage.php)
header('Location: premierepage.php');
exit;
?>