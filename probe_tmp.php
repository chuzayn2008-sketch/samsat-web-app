<?php
$t0=microtime(true);
require_once __DIR__.'/config/app.php';
$t1=microtime(true);
$c=$pdo->query("SELECT COUNT(*) FROM kendaraan_bermotor")->fetchColumn();
$t2=microtime(true);
header('Content-Type: application/json');
echo json_encode(['require_connect_ms'=>round(($t1-$t0)*1000),'count_ms'=>round(($t2-$t1)*1000),'count'=>$c]);