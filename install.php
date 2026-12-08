<?php
require_once __DIR__.'/config/app.php';
$messages = [];
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
      id_user INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL,
      username VARCHAR(50) NOT NULL UNIQUE, email VARCHAR(120) DEFAULT NULL,
      password VARCHAR(255) NOT NULL,
      role ENUM('admin','petugas','masyarakat') NOT NULL,
      id_wp INT DEFAULT NULL, id_petugas INT DEFAULT NULL,
      status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      CONSTRAINT fk_users_wp FOREIGN KEY (id_wp) REFERENCES wajib_pajak(id_wp) ON DELETE SET NULL,
      CONSTRAINT fk_users_petugas FOREIGN KEY (id_petugas) REFERENCES petugas_loket(id_petugas) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $count = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare("INSERT INTO users(nama,username,email,password,role,id_wp,id_petugas) VALUES(?,?,?,?,?,?,?)");
        $rows = [
          ['Administrator SAMSAT','admin','admin@samsat.local','admin123','admin',null,null],
          ['Rina Amelia','rina01','rina@samsat.local','rina123','petugas',null,1],
          ['Vina Hidayatul Ulyah','vina','vina@samsat.local','vina123','masyarakat',1,null],
        ];
        foreach ($rows as $r) { $r[3] = password_hash($r[3], PASSWORD_DEFAULT); $stmt->execute($r); }
        $messages[] = 'Tiga akun demo berhasil dibuat.';
    } else $messages[] = 'Tabel users sudah berisi akun; akun demo tidak ditimpa.';
    $messages[] = 'Instalasi selesai. Demi keamanan, hapus file install.php setelah berhasil.';
} catch (Throwable $e) { $messages[] = 'Gagal: '.$e->getMessage(); }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Instalasi SAMSAT</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-5"><div class="card shadow-sm mx-auto" style="max-width:650px"><div class="card-body p-4"><h3>Instalasi akun SAMSAT</h3><?php foreach($messages as $m):?><div class="alert alert-info"><?=e($m)?></div><?php endforeach?><a class="btn btn-primary" href="auth/login.php">Ke halaman login</a><hr><p class="mb-1"><b>Admin:</b> admin / admin123</p><p class="mb-1"><b>Petugas:</b> rina01 / rina123</p><p class="mb-0"><b>Masyarakat:</b> vina / vina123</p></div></div></div></body></html>
