<?php
require_once __DIR__ . '/bootstrap.php';
require_login();
if ((current_user()['role'] ?? 'member') !== 'admin') {
    http_response_code(403);
    exit('Access denied.');
}
function admin_flash(string $message, string $type = 'success'): void {
    $_SESSION['admin_flash'] = ['message'=>$message, 'type'=>$type];
}
function admin_take_flash(): ?array {
    $flash = $_SESSION['admin_flash'] ?? null;
    unset($_SESSION['admin_flash']);
    return $flash;
}
