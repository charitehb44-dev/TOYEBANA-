<?php
declare(strict_types=1);

/*
 * Copiez ce fichier en config.php et renseignez les identifiants MySQL.
 * Ne publiez jamais config.php avec vos vrais mots de passe.
 */
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'toyebana',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => 'TOYEBANA',
        'base_url' => getenv('APP_URL') ?: '',
        'session_name' => 'toyebana_session',
    ],
];
