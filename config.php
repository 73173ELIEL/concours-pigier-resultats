<?php
/**
 * Configuration de l'application.
 * Les valeurs peuvent être surchargées par des variables d'environnement
 * (utile en production ou dans un conteneur).
 */

return [
    'db' => [
        'host'     => getenv('DB_HOST') ?: 'localhost',
        'port'     => getenv('DB_PORT') ?: '3306',
        'name'     => getenv('DB_NAME') ?: 'concours_pigier',
        'user'     => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
    ],

    // Identifiants administrateur.
    // Mot de passe par défaut : "admin" — à changer en production :
    //   php -r "echo password_hash('nouveau_mdp', PASSWORD_DEFAULT);"
    'admin' => [
        'login'         => getenv('ADMIN_LOGIN') ?: 'admin',
        'password_hash' => getenv('ADMIN_PASSWORD_HASH')
            ?: '$2y$10$400.7ymg6RqZPdZzbvEYpufJD3Tt8OUhb6eqh3paBd3gWcD6d0l4.',
    ],

    // Règles de calcul du concours
    'concours' => [
        'annee'          => '2025–2026',
        'coef_info'      => 2,
        'coef_anglais'   => 1,
        'seuil_admission'=> 10,
        'filieres'       => [
            'RGL'   => 'RGL (Génie Logiciel)',
            'IDA'   => 'IDA',
            'RHCOM' => 'RHCOM',
        ],
    ],
];
