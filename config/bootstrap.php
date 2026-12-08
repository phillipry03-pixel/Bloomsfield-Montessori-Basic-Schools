<?php
declare(strict_types=1);

$configFile = __DIR__ . '/local.php';
$config = require is_file($configFile) ? $configFile : __DIR__ . '/config.php';
date_default_timezone_set($config['timezone'] ?? 'Africa/Lagos');

require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/csrf.php';
require_once __DIR__ . '/../app/student_scope.php';

try {
    $pdo = db($config['db']);
} catch (Throwable $e) {
    error_log('Bloomsfield database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('<h1>Database connection failed</h1><p>Check the database environment variables and confirm the hosted MySQL database is reachable.</p>');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name($config['session_name'] ?? 'bloomsfield_session');
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => $secure,
        'httponly' => true, 'samesite' => 'Lax'
    ]);
    require_once __DIR__ . '/../app/mysql_session_handler.php';
    session_set_save_handler(new MySqlSessionHandler($pdo), true);
    session_start();
}
