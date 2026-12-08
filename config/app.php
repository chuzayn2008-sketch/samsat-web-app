<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/database.php';
function e($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function current_user() { return $_SESSION['user'] ?? null; }
function require_login() {
    if (!current_user()) { header('Location: ../auth/login.php'); exit; }
}
function require_roles($roles) {
    require_login();
    if (!in_array(current_user()['role'], (array)$roles, true)) {
        http_response_code(403); exit('Akses ditolak. Anda tidak memiliki izin membuka halaman ini.');
    }
}
function flash($msg = null, $type = 'success') {
    if ($msg !== null) { $_SESSION['flash'] = ['msg'=>$msg, 'type'=>$type]; return; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function go($url) { header("Location: $url"); exit; }
