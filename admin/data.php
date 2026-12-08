<?php
require_once __DIR__.'/../config/app.php';
require_roles(['admin','petugas']);
$modules = [
'pemilik'=>['title'=>'Data Pemilik Kendaraan','table'=>'wajib_pajak','pk'=>'id_wp','fields'=>['nik'=>'NIK','nama'=>'Nama lengkap','alamat'=>'Alamat','no_hp'=>'Nomor telepon'],'search'=>['nik','nama','alamat']],
'kendaraan'=>['title'=>'Data Kendaraan','table'=>'kendaraan_bermotor','pk'=>'id_kendaraan','fields'=>['id_wp'=>'Pemilik','id_jenis_kendaraan'=>'Jenis kendaraan','nomor_polisi'=>'Nomor polisi','nomor_rangka'=>'Nomor rangka','nomor_mesin'=>'Nomor mesin'],'search'=>['nomor_polisi','nomor_rangka','nomor_mesin']],
'jenis'=>['title'=>'Jenis Kendaraan','table'=>'jenis_kendaraan','pk'=>'id_jenis_kendaraan','fields'=>['nama_jenis'=>'Nama jenis'],'search'=>['nama_jenis']],
'pajak'=>['title'=>'Penetapan Pajak','table'=>'penetapan_pajak','pk'=>'id_penetapan','fields'=>['id_kendaraan'=>'Kendaraan','tahun_pajak'=>'Tahun pajak','tanggal_penetapan'=>'Tanggal penetapan','status'=>'Status'],'search'=>['tahun_pajak','status']],
'petugas'=>['title'=>'Data Petugas Loket','table'=>'petugas_loket','pk'=>'id_petugas','fields'=>['nama_petugas'=>'Nama petugas','username'=>'Username'],'search'=>['nama_petugas','username']],
'pembayaran'=>['title'=>'Data Pembayaran','table'=>'pembayaran','pk'=>'id_pembayaran','fields'=>['id_penetapan'=>'Penetapan pajak','id_petugas'=>'Petugas','tanggal_bayar'=>'Tanggal bayar','jumlah_bayar'=>'Jumlah bayar','metode_bayar'=>'Metode bayar'],'search'=>['tanggal_bayar','metode_bayar']]
];
$m=$_GET['m']??'kendaraan'; if(!isset($modules[$m])) exit('Modul tidak ditemukan');
$c=$modules[$m]; $table=$c['table']; $pk=$c['pk']; $isAdmin=current_user()['role']==='admin';
if(!$isAdmin && in_array($m,['petugas','jenis'],true)) {http_response_code(403);exit('Khusus admin.');}
function options_for($field,$pdo){
 if($field==='id_wp')return $pdo->query("SELECT id_wp id,nama label FROM wajib_pajak ORDER BY nama")->fetchAll();
 if($field==='id_jenis_kendaraan')return $pdo->query("SELECT id_jenis_kendaraan id,nama_jenis label FROM jenis_kendaraan")->fetchAll();
 if($field==='id_kendaraan')return $pdo->query("SELECT k.id_kendaraan id,CONCAT(k.nomor_polisi,' — ',w.nama) label FROM kendaraan_bermotor k JOIN wajib_pajak w ON w.id_wp=k.id_wp ORDER BY k.nomor_polisi")->fetchAll();
 if($field==='id_penetapan')return $pdo->query("SELECT p.id_penetapan id,CONCAT(k.nomor_polisi,' — ',p.tahun_pajak,' (',p.status,')') label FROM penetapan_pajak p JOIN kendaraan_bermotor k ON k.id_kendaraan=p.id_kendaraan")->fetchAll();
 if($field==='id_petugas')return $pdo->query("SELECT id_petugas id,nama_petugas label FROM petugas_loket")->fetchAll();
 return [];
}
$edit=null;
if(isset($_GET['edit'])){$s=$pdo->prepare("SELECT * FROM `$table` WHERE `$pk`=?");$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
if(isset($_GET['delete']) && $isAdmin){try{$s=$pdo->prepare("DELETE FROM `$table` WHERE `$pk`=?");$s->execute([(int)$_GET['delete']]);flash('Data berhasil dihapus.');}catch(Throwable $e){flash('Data tidak dapat dihapus karena masih memiliki relasi.','error');}go("data.php?m=$m");}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['_id']??0);$vals=[];
 foreach($c['fields'] as $f=>$label){$v=trim($_POST[$f]??'');if($v==='')$v=null;$vals[$f]=$v;}
 try{
  if($id){$sets=implode(',',array_map(fn($f)=>"`$f`=?",array_keys($vals)));$vals[]=$id;$q=$pdo->prepare("UPDATE `$table` SET $sets WHERE `$pk`=?");$q->execute(array_values($vals));}
  else{$cols=implode(',',array_map(fn($f)=>"`$f`",array_keys($vals)));$marks=implode(',',array_fill(0,count($vals),'?'));$q=$pdo->prepare("INSERT INTO `$table` ($cols) VALUES ($marks)");$q->execute(array_values($vals));}
  flash('Data berhasil disimpan.');go("data.php?m=$m");
 }catch(Throwable $e){$error='Gagal menyimpan: '.$e->getMessage();}
}
$search=trim($_GET['q']??'');$where='';$params=[];
if($search!==''){$where=' WHERE '.implode(' OR ',array_map(fn($f)=>"`$f` LIKE ?", $c['search']));foreach($c['search'] as $f)$params[]="%$search%";}
$q=$pdo->prepare("SELECT * FROM `$table` $where ORDER BY `$pk` DESC LIMIT 250");$q->execute($params);$rows=$q->fetchAll();
$page_title=$c['title'];require __DIR__.'/../includes/header.php';require __DIR__.'/../includes/sidebar.php';
?>
<div class="page-heading"><div><h4><?=$c['title']?></h4><p>Kelola dan perbarui informasi secara terintegrasi.</p></div></div>
<?php if(!empty($error)):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<div class="row g-4"><div class="col-xl-4"><div class="panel"><h6 class="panel-title"><?=$edit?'Ubah':'Tambah'?> Data</h6><form method="post"><input type="hidden" name="_id" value="<?=e($edit[$pk]??'')?>"><?php foreach($c['fields'] as $f=>$label):?><div class="mb-3"><label class="form-label"><?=$label?></label>
<?php if(in_array($f,['id_wp','id_jenis_kendaraan','id_kendaraan','id_penetapan','id_petugas'])):?><select class="form-select" name="<?=$f?>" required><option value="">Pilih <?=$label?></option><?php foreach(options_for($f,$pdo) as $o):?><option value="<?=$o['id']?>" <?=((string)($edit[$f]??'')===(string)$o['id'])?'selected':''?>><?=e($o['label'])?></option><?php endforeach?></select>
<?php elseif($f==='status'):?><select class="form-select" name="<?=$f?>"><option <?=($edit[$f]??'')==='Belum Lunas'?'selected':''?>>Belum Lunas</option><option <?=($edit[$f]??'')==='Lunas'?'selected':''?>>Lunas</option></select>
<?php elseif($f==='tanggal_penetapan'||$f==='tanggal_bayar'):?><input class="form-control" type="date" name="<?=$f?>" value="<?=e($edit[$f]??date('Y-m-d'))?>" required>
<?php elseif($f==='tahun_pajak'):?><input class="form-control" type="number" min="2000" max="2100" name="<?=$f?>" value="<?=e($edit[$f]??date('Y'))?>" required>
<?php elseif($f==='jumlah_bayar'):?><input class="form-control" type="number" min="0" step="0.01" name="<?=$f?>" value="<?=e($edit[$f]??'')?>" required>
<?php else:?><input class="form-control" name="<?=$f?>" value="<?=e($edit[$f]??'')?>" required><?php endif?></div><?php endforeach?><button class="btn btn-primary"><?=$edit?'Simpan Perubahan':'Simpan Data'?></button><?php if($edit):?><a class="btn btn-light" href="data.php?m=<?=$m?>">Batal</a><?php endif?></form></div></div>
<div class="col-xl-8"><div class="panel"><div class="d-flex justify-content-between align-items-center mb-3"><h6 class="panel-title mb-0">Daftar Data <span class="badge-soft"><?=count($rows)?> record</span></h6><form class="d-flex gap-2"><input type="hidden" name="m" value="<?=$m?>"><input class="form-control" name="q" value="<?=e($search)?>" placeholder="Cari data..."><button class="btn btn-outline-primary">Cari</button></form></div><div class="table-responsive"><table class="table table-hover"><thead><tr><?php foreach($c['fields'] as $label):?><th><?=$label?></th><?php endforeach?><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><?php foreach($c['fields'] as $f=>$label):?><td><?=e($r[$f]??'-')?></td><?php endforeach?><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?m=<?=$m?>&edit=<?=$r[$pk]?>"><i class="bi bi-pencil"></i></a> <?php if($isAdmin):?><a class="btn btn-sm btn-outline-danger" data-confirm="Data ini akan dihapus." href="?m=<?=$m?>&delete=<?=$r[$pk]?>"><i class="bi bi-trash"></i></a><?php endif?></td></tr><?php endforeach?><?php if(!$rows):?><tr><td colspan="<?=count($c['fields'])+1?>" class="empty-state">Belum ada data yang cocok.</td></tr><?php endif?></tbody></table></div><div class="small text-secondary">Menampilkan maksimal 250 data. Gunakan kolom pencarian untuk menyaring hasil.</div></div></div></div>
<?php require __DIR__.'/../includes/footer.php';?>
