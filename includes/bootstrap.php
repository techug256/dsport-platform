<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime'=>0, 'path'=>'/', 'secure'=>$https, 'httponly'=>true, 'samesite'=>'Lax'
    ]);
    session_start();
}
define('APP_NAME', 'DSport');
define('BASE_URL', '');
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function is_logged_in(): bool { return isset($_SESSION['user']['id']); }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!is_logged_in()) { header('Location: login.php'); exit; } }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): bool { return isset($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', (string)$_POST['csrf']); }
function db(): ?PDO {
    static $pdo = false;
    if ($pdo !== false) return $pdo;
    $local = __DIR__ . '/../config/database.local.php';
    $cfg = require is_file($local) ? $local : __DIR__ . '/../config/database.php';
    if (empty($cfg['configured'])) { $pdo = null; return null; }
    try {
        $pdo = new PDO($cfg['dsn'], $cfg['username'], $cfg['password'], [
            PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES=>false
        ]);
    } catch (PDOException $ex) {
        error_log($ex->getMessage()); $pdo = null;
    }
    return $pdo;
}
function has_active_subscription(int $userId): bool {
    $pdo = db(); if (!$pdo) return false;
    $q = $pdo->prepare("SELECT 1 FROM subscriptions WHERE user_id=? AND status='active' AND starts_at<=NOW() AND ends_at>NOW() LIMIT 1");
    $q->execute([$userId]); return (bool)$q->fetchColumn();
}
