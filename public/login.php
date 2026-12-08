<?php
require_once __DIR__ . '/../config/bootstrap.php';
if (current_user()) redirect('index.php');
$error = '';
if (is_post()) {
    verify_csrf();
    $email = trim((string)post('email'));
    $password = (string)post('password');
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && (int)$user['is_active'] === 1 && password_verify($password, $user['password_hash'])) {
        login_user($user);
        $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$user['id']]);
        redirect('index.php');
    }
    $error = 'Email or password is incorrect, or this account is inactive.';
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Portal login · Bloomsfield</title><link rel="stylesheet" href="assets/portal.css"></head><body class="login-body"><div class="login-card"><a class="brand login-brand" href="../index.html"><span class="brand-icon">B✿</span><span><b>BLOOMSFIELD</b><small>MONTESSORI BASIC SCHOOLS</small></span></a><p class="eyebrow">WELCOME BACK</p><h1>School portal</h1><p class="muted">Sign in to continue to your dashboard.</p><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post" class="stack"><?= csrf_field() ?><label>Email address<input type="email" name="email" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn" type="submit">Sign in</button></form><p class="login-help">Need an account? Contact the school administrator.</p><a class="back-link" href="../index.html">← Back to school website</a></div></body></html>
