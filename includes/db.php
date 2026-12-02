<?php
/**
 * Connexion PDO à MySQL.
 */

try {
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $config['db']['host'],
        $config['db']['port'],
        $config['db']['name']
    );

    $cnx = new PDO($dsn, $config['db']['user'], $config['db']['password'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log('Connexion BD impossible : ' . $e->getMessage());
    http_response_code(500);
    exit('Service momentanément indisponible : impossible de se connecter à la base de données. '
        . 'Vérifiez que MySQL est démarré et que la base « ' . htmlspecialchars($config['db']['name']) . ' » est importée.');
}
