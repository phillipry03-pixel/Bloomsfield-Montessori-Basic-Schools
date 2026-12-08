<?php
declare(strict_types=1);

function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}
function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
function request_method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }
function post(string $key, mixed $default = ''): mixed { return $_POST[$key] ?? $default; }
function query(string $key, mixed $default = ''): mixed { return $_GET[$key] ?? $default; }
function app_config(string $key, mixed $default = null): mixed {
    global $config;
    return $config[$key] ?? $default;
}
function money(int|float|string|null $amount): string {
    return '₦' . number_format((float)$amount, 2);
}
function initials(string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    return strtoupper(substr($parts[0] ?? 'B', 0, 1) . substr($parts[1] ?? '', 0, 1));
}
function safe_date(?string $date, string $format = 'd M Y'): string {
    if (!$date) return '—';
    $ts = strtotime($date);
    return $ts ? date($format, $ts) : '—';
}
function is_post(): bool { return request_method() === 'POST'; }
