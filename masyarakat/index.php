<?php
require_once __DIR__.'/../config/app.php';require_roles(['masyarakat']);
$id=current_user()['id_wp'];if(!$id){exit('Akun masyarakat belum dihubungkan ke data wajib pajak.');}
$s=$pdo->prepare("SELECT k.*,j.nama_jenis FROM kendaraan_bermotor k JOIN jenis_kendaraan j ON j.id_jenis_kendaraan=k.id_jenis_kendaraan WHERE k.id_wp=?");$s->execute([$id]);$cars=$s->fetchAll();
$s=$pdo->prepare("SELECT p.*,k.nomor_polisi FROM penetapan_pajak p JOIN kendaraan_bermotor k ON k.id_kendaraan=p.id_kendaraan WHERE k.id_wp=? ORDER BY p.tahun_pajak DESC");$s->execute([$id]);$taxes=$s->fetchAll();
$page_title='Kendaraan Saya';require __DIR__.'/../includes/header.php';require __DIR__.'/../includes/sidebar.php';
?>
<div class="page-heading"><div><h4>Halo, <?=e(current_user()['nama'])?>!</h4><p>Berikut informasi kendaraan dan kewajiban pajak yang terhubung dengan akunmu.</p></div></div>
<div class="row g-3 mb-4"><div class="col-md-4"><div class="stat-card"><div><div class="label">Kendaraan terdaftar</div><h3><?=count($cars)?></h3></div><div class="stat-icon"><i class="bi bi-car-front"></i></div></div></div><div class="col-md-4"><div class="stat-card"><div><div class="label">Penetapan pajak</div><h3><?=count($taxes)?></h3></div><div class="stat-icon"><i class="bi bi-receipt"></i></div></div></div></div>
<div class="panel mb-4"><h6 class="panel-title">Daftar kendaraan saya</h6><div class="table-responsive"><table class="table"><thead><tr><th>Nomor Polisi</th><th>Nomor Rangka</th><th>Nomor Mesin</th><th>Jenis</th></tr></thead><tbody><?php foreach($cars as $c):?><tr><td><b><?=e($c['nomor_polisi'])?></b></td><td><?=e($c['nomor_rangka'])?></td><td><?=e($c['nomor_mesin'])?></td><td><?=e($c['nama_jenis'])?></td></tr><?php endforeach?></tbody></table></div></div>
<div class="panel"><h6 class="panel-title">Status pajak kendaraan</h6><div class="table-responsive"><table class="table"><thead><tr><th>Nomor Polisi</th><th>Tahun Pajak</th><th>Tanggal Penetapan</th><th>Status</th></tr></thead><tbody><?php foreach($taxes as $t):?><tr><td><?=e($t['nomor_polisi'])?></td><td><?=e($t['tahun_pajak'])?></td><td><?=e($t['tanggal_penetapan'])?></td><td><span class="badge <?= $t['status']==='Lunas'?'text-bg-success':'text-bg-warning'?>"><?=e($t['status'])?></span></td></tr><?php endforeach?></tbody></table></div></div>
<?php require __DIR__.'/../includes/footer.php';?>
