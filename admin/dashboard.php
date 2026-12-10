<?php
require_once __DIR__.'/../config/app.php';require_roles(['admin','petugas']);
// 6 stat dalam 1 query (hemat 5 roundtrip ke DB jauh)
$agg=$pdo->query("SELECT 'kendaraan' k,COUNT(*) v FROM kendaraan_bermotor
UNION ALL SELECT 'pemilik',COUNT(*) FROM wajib_pajak
UNION ALL SELECT 'roda2',COUNT(*) FROM kendaraan_bermotor WHERE id_jenis_kendaraan=1
UNION ALL SELECT 'roda4',COUNT(*) FROM kendaraan_bermotor WHERE id_jenis_kendaraan=2
UNION ALL SELECT 'transaksi',COUNT(*) FROM pembayaran
UNION ALL SELECT 'pendapatan',COALESCE(SUM(jumlah_bayar),0) FROM pembayaran")->fetchAll();
$a=array_column($agg,'v','k');
$stats=[
['Total Kendaraan',$a['kendaraan'],'bi-car-front'],
['Total Pemilik',$a['pemilik'],'bi-people'],
['Kendaraan Roda 2',$a['roda2'],'bi-bicycle'],
['Kendaraan Roda 4',$a['roda4'],'bi-car-front-fill'],
['Transaksi Pembayaran',$a['transaksi'],'bi-credit-card'],
['Pendapatan Pajak',$a['pendapatan'],'bi-cash-stack']];
$latest=$pdo->query("SELECT k.nomor_polisi,w.nama,j.nama_jenis FROM kendaraan_bermotor k JOIN wajib_pajak w ON w.id_wp=k.id_wp JOIN jenis_kendaraan j ON j.id_jenis_kendaraan=k.id_jenis_kendaraan ORDER BY k.id_kendaraan DESC LIMIT 6")->fetchAll();
$payments=$pdo->query("SELECT b.tanggal_bayar,b.jumlah_bayar,b.metode_bayar,k.nomor_polisi,w.nama FROM pembayaran b JOIN penetapan_pajak p ON p.id_penetapan=b.id_penetapan JOIN kendaraan_bermotor k ON k.id_kendaraan=p.id_kendaraan JOIN wajib_pajak w ON w.id_wp=k.id_wp ORDER BY b.id_pembayaran DESC LIMIT 6")->fetchAll();
$byType=$pdo->query("SELECT j.nama_jenis label,COUNT(*) total FROM kendaraan_bermotor k JOIN jenis_kendaraan j ON j.id_jenis_kendaraan=k.id_jenis_kendaraan GROUP BY j.id_jenis_kendaraan")->fetchAll();
$byMonth=$pdo->query("SELECT to_char(tanggal_bayar,'Mon') bulan, SUM(jumlah_bayar) total, extract(month from tanggal_bayar) no_bulan FROM pembayaran WHERE extract(year from tanggal_bayar)=extract(year from current_date) GROUP BY no_bulan, to_char(tanggal_bayar,'Mon') ORDER BY no_bulan")->fetchAll();
$statuses=$pdo->query("SELECT status,COUNT(*) total FROM penetapan_pajak GROUP BY status")->fetchAll();
$page_title='Dashboard';require __DIR__.'/../includes/header.php';require __DIR__.'/../includes/sidebar.php';
?>
<div class="page-heading"><div><h4>Dashboard Overview</h4><p>Ringkasan administrasi kendaraan bermotor.</p></div><span class="badge-soft"><?=date('d F Y')?></span></div>
<div class="row g-3 mb-4"><?php foreach($stats as $i=>$s):?><div class="col-6 col-xl-4"><div class="stat-card"><div><div class="label"><?=$s[0]?></div><h3><?=($i===5)?rupiah($s[1]):number_format((int)$s[1])?></h3></div><div class="stat-icon"><i class="bi <?=$s[2]?>"></i></div></div></div><?php endforeach?></div>
<div class="row g-3 mb-4"><div class="col-lg-5"><div class="panel h-100"><h6 class="panel-title">Kendaraan berdasarkan jenis</h6><canvas id="typeChart" height="210"></canvas></div></div><div class="col-lg-7"><div class="panel h-100"><h6 class="panel-title">Pendapatan pembayaran per bulan</h6><canvas id="monthChart" height="210"></canvas></div></div></div>
<div class="row g-3"><div class="col-lg-6"><div class="panel"><h6 class="panel-title">Kendaraan terbaru</h6><div class="table-responsive"><table class="table"><thead><tr><th>Nomor Polisi</th><th>Pemilik</th><th>Jenis</th></tr></thead><tbody><?php foreach($latest as $r):?><tr><td><b><?=e($r['nomor_polisi'])?></b></td><td><?=e($r['nama'])?></td><td><?=e($r['nama_jenis'])?></td></tr><?php endforeach?></tbody></table></div></div></div><div class="col-lg-6"><div class="panel"><h6 class="panel-title">Pembayaran terbaru</h6><div class="table-responsive"><table class="table"><thead><tr><th>Tanggal</th><th>Nomor Polisi</th><th>Total</th></tr></thead><tbody><?php foreach($payments as $r):?><tr><td><?=e($r['tanggal_bayar'])?></td><td><?=e($r['nomor_polisi'])?></td><td><?=rupiah($r['jumlah_bayar'])?></td></tr><?php endforeach?></tbody></table></div></div></div></div>
<script>
new Chart(document.getElementById('typeChart'),{type:'doughnut',data:{labels:<?=json_encode(array_column($byType,'label'))?>,datasets:[{data:<?=json_encode(array_map('intval',array_column($byType,'total')))?>,backgroundColor:['#0e7490','#22d3ee','#67e8f9']}]},options:{plugins:{legend:{position:'bottom'}}}});
new Chart(document.getElementById('monthChart'),{type:'bar',data:{labels:<?=json_encode(array_column($byMonth,'bulan'))?>,datasets:[{label:'Pendapatan (Rp)',data:<?=json_encode(array_map('floatval',array_column($byMonth,'total')))?>,backgroundColor:'#22d3ee',borderRadius:7}]},options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}});
</script>
<?php require __DIR__.'/../includes/footer.php';?>
