<?php
require_once __DIR__.'/config/app.php';
if (current_user()) {
    $role = current_user()['role'];
    header('Location: '.($role==='masyarakat'?'masyarakat/index.php':($role==='petugas'?'petugas/index.php':'admin/dashboard.php')));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['intent'] ?? '')==='guest') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? AND status='Aktif' LIMIT 1");
    $stmt->execute(['tamu']);
    if ($u = $stmt->fetch()) {
        $_SESSION['user'] = ['id'=>$u['id_user'],'nama'=>$u['nama'],'username'=>$u['username'],'role'=>$u['role'],'id_wp'=>$u['id_wp'],'id_petugas'=>$u['id_petugas']];
        header('Location: masyarakat/index.php');
        exit;
    }
    $error = 'Mode kunjungan sedang tidak tersedia.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SAMSAT | Beranda</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head>
<body class="login-bg"><div class="login-card"><div class="brand-mark">S</div><h3 class="text-center fw-bold">SISTEM INFORMASI<br>KENDARAAN BERMOTOR</h3><p class="text-center text-secondary mb-4">SAMSAT • Portal Administrasi Digital</p>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif?>
<form method="post" action="auth/login.php"><label class="form-label">Username atau Email</label><input class="form-control mb-3" name="username" required autofocus placeholder="Masukkan username/email"><label class="form-label">Password</label><div class="input-group mb-3"><input class="form-control" type="password" id="password" name="password" required placeholder="Masukkan password"><button class="btn btn-outline-secondary" type="button" onclick="let p=document.getElementById('password');p.type=p.type==='password'?'text':'password'">Lihat</button></div><button class="btn btn-primary w-100 py-2">Masuk (Admin / Petugas)</button></form>
<p class="text-center text-secondary small my-3">— atau —</p>
<form method="post"><input type="hidden" name="intent" value="guest"><button class="btn btn-outline-light w-100 py-2">Masuk sebagai Pengunjung<br><span class="small text-secondary">Tanpa password • hanya lihat status pajak</span></button></form>
<div class="small text-center text-secondary mt-4">Belum punya akun? Gunakan tombol pengunjung di atas.</div></div></body></html>
