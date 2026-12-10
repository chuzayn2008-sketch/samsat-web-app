<?php
require_once __DIR__.'/../config/app.php';
if (current_user() && current_user()['username'] !== 'tamu') { header('Location: ../index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE (username=? OR email=?) AND status='Aktif' LIMIT 1");
    $stmt->execute([$username,$username]); $u = $stmt->fetch();
    if ($u && password_verify($password,$u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$u['id_user'],'nama'=>$u['nama'],'username'=>$u['username'],'role'=>$u['role'],'id_wp'=>$u['id_wp'],'id_petugas'=>$u['id_petugas']];
        go('../index.php');
    } else $error = 'Username/email atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | SAMSAT</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/style.css" rel="stylesheet"></head>
<body class="login-bg"><div class="login-card"><div class="brand-mark">S</div><h3 class="text-center fw-bold">SISTEM INFORMASI<br>KENDARAAN BERMOTOR</h3><p class="text-center text-secondary mb-4">SAMSAT • Portal Administrasi Digital</p>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif?>
<form method="post"><label class="form-label">Username atau Email</label><input class="form-control mb-3" name="username" required autofocus placeholder="Masukkan username/email"><label class="form-label">Password</label><div class="input-group mb-4"><input class="form-control" type="password" id="password" name="password" required placeholder="Masukkan password"><button class="btn btn-outline-secondary" type="button" onclick="let p=document.getElementById('password');p.type=p.type==='password'?'text':'password'">Lihat</button></div><button class="btn btn-primary w-100 py-2">Masuk ke aplikasi</button></form>
<div class="small text-center text-secondary mt-4">Gunakan akun demo setelah menjalankan install.php</div></div></body></html>
