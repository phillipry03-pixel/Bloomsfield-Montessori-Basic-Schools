<?php
declare(strict_types=1);

// Vercel: set these in Project Settings > Environment Variables.
// Local XAMPP: these defaults work with the setup in README.md.
return [
    'app_name' => 'Bloomsfield Montessori Basic Schools',
    'base_url' => rtrim((string)(getenv('APP_BASE_URL') ?: ''), '/'),
    'timezone' => 'Africa/Lagos',
    'session_name' => 'bloomsfield_session',
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'bloomsfield_school',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
    ],
];
