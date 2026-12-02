<?php
$serveur = "localhost";
$user    = "root";
$pwd     = "";
$BD      = "vericationresultat";

try {
    $cnx = new PDO(
        'mysql:host=' . $serveur . ';dbname=' . $BD . '',
        $user,
        $pwd
    );
} catch (Exception $e) {
    die("Erreur de connexion au serveur : " . $e->getMessage());
}
?>