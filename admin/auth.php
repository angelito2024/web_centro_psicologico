<?php
require_once __DIR__ . '/../inc/blog.php';
require_once __DIR__ . '/../inc/rate-limit.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_LOCKOUT_SECONDS = 300; // 5 minutos

function admin_config(): array
{
    $file = __DIR__ . '/admin-config.php';
    if (!is_file($file)) {
        return [];
    }
    $config = require $file;
    return is_array($config) ? $config : [];
}

function is_logged_in(): bool
{
    return !empty($_SESSION['admin_logged_in']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// El bloqueo se guarda por IP en el servidor: borrar la cookie no lo reinicia
function login_locked_out(): bool
{
    return rate_limit_exceeded('login', LOGIN_MAX_ATTEMPTS, LOGIN_LOCKOUT_SECONDS);
}

function register_failed_login(): void
{
    rate_limit_hit('login', LOGIN_LOCKOUT_SECONDS);
}

function register_successful_login(): void
{
    $_SESSION['admin_logged_in'] = true;
    rate_limit_reset('login');
    session_regenerate_id(true);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash_old(array $data, string $error): void
{
    $_SESSION['flash_old'] = $data;
    $_SESSION['flash_error'] = $error;
}

function get_and_clear_flash(): array
{
    $old = $_SESSION['flash_old'] ?? null;
    $error = $_SESSION['flash_error'] ?? '';
    unset($_SESSION['flash_old'], $_SESSION['flash_error']);
    return ['old' => $old, 'error' => $error];
}
