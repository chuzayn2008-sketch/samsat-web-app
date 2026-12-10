<?php
require_once __DIR__.'/config/app.php';
if (!current_user()) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? AND status='Aktif' LIMIT 1");
    $stmt->execute(['tamu']);
    if ($u = $stmt->fetch()) {
        $_SESSION['user'] = ['id'=>$u['id_user'],'nama'=>$u['nama'],'username'=>$u['username'],'role'=>$u['role'],'id_wp'=>$u['id_wp'],'id_petugas'=>$u['id_petugas']];
    } else { header('Location: auth/login.php'); exit; }
}
$role = current_user()['role'];
header('Location: '.($role==='masyarakat'?'masyarakat/index.php':($role==='petugas'?'petugas/index.php':'admin/dashboard.php')));
exit;
