<?php
require_once __DIR__.'/config/app.php';
if (!current_user()) { header('Location: auth/login.php'); exit; }
$role = current_user()['role'];
header('Location: '.($role==='masyarakat'?'masyarakat/index.php':($role==='petugas'?'petugas/index.php':'admin/dashboard.php')));
exit;
