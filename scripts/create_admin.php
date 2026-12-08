<?php
/*
 * Run once from command line:
 * php scripts/create_admin.php
 * Delete this script after creating the first administrator.
 */
$configFile = __DIR__ . '/../config/local.php';
$config = require is_file($configFile) ? $configFile : require __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/db.php';
$pdo = db($config['db']);
$name = trim(readline('Administrator full name: '));
$email = strtolower(trim(readline('Administrator email: ')));
echo "Password (input will be visible in this basic CLI setup): ";
$password = trim(fgets(STDIN));
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
    fwrite(STDERR, "Use a name, valid email and password of at least 12 characters.\n");
    exit(1);
}
$stmt = $pdo->prepare("INSERT INTO users(full_name,email,password_hash,role,is_active) VALUES(?,?,?,'admin',1)");
$stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
echo "Admin account created. Delete scripts/create_admin.php now.\n";
