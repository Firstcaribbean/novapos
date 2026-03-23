<?php

$appUrl = getenv('APP_URL');

if (!$appUrl && isset($_SERVER['HTTP_HOST'])) {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $https ? 'https' : 'http';
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $basePath = rtrim(str_replace(['/index.php', '/public'], '', $scriptName), '/');
    $appUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . $basePath;
}

return [
    'name' => 'NovaPOS',
    'base_url' => $appUrl ?: 'http://localhost/POS',
    'timezone' => getenv('APP_TIMEZONE') ?: 'Africa/Lagos',
    'session_name' => 'novapos_session',
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'database' => getenv('DB_DATABASE') ?: 'novapos',
        'username' => getenv('DB_USERNAME') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
    ],
];
