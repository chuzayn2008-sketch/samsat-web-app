<aside class="sidebar"><a class="side-brand" href="../index.php"><span class="brand-mini">S</span><span><b>SAMSAT</b><small>Vehicle Information System</small></span></a><div class="side-label">MENU UTAMA</div>
<a href="../admin/dashboard.php"><i class="bi bi-grid-1x2"></i> Dashboard</a>
<?php if(in_array($u['role'],['admin','petugas'])): ?>
<div class="side-label">MASTER DATA</div>
<a href="../admin/data.php?m=pemilik"><i class="bi bi-people"></i> Data Pemilik</a>
<a href="../admin/data.php?m=kendaraan"><i class="bi bi-car-front"></i> Data Kendaraan</a>
<a href="../admin/data.php?m=jenis"><i class="bi bi-tags"></i> Jenis Kendaraan</a>
<a href="../admin/data.php?m=pajak"><i class="bi bi-receipt"></i> Penetapan Pajak</a>
<a href="../admin/data.php?m=pembayaran"><i class="bi bi-credit-card"></i> Pembayaran</a>
<a href="../admin/data.php?m=petugas"><i class="bi bi-person-badge"></i> Data Petugas</a>
<?php endif; ?>
<a href="../admin/laporan.php"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
<?php if($u['role']==='masyarakat'):?><a href="../masyarakat/index.php"><i class="bi bi-car-front-fill"></i> Kendaraan Saya</a><?php endif;?>
<div class="side-label">AKUN</div><a href="../admin/profil.php"><i class="bi bi-gear"></i> Pengaturan Akun</a><a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
<div class="sidebar-foot">© <?=date('Y')?> SAMSAT Digital</div></aside><main class="main-area"><nav class="topbar"><div><span class="text-secondary small">Sistem Informasi Kendaraan Bermotor</span><h5 class="mb-0"><?=e($title)?></h5></div><div class="user-chip"><span class="avatar"><?=e(strtoupper(substr($u['nama'],0,1)))?></span><span><b><?=e($u['nama'])?></b><small><?=e(ucfirst($u['role']))?></small></span></div></nav><section class="content-area">
<?php $f=flash(); if($f):?><script>document.addEventListener('DOMContentLoaded',()=>Swal.fire({toast:true,position:'top-end',showConfirmButton:false,timer:2600,icon:<?=json_encode($f['type'])?>,title:<?=json_encode($f['msg'])?>}));</script><?php endif;?>
