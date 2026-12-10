<?php
// Konfigurasi mendukung dua lingkungan:
// 1) XAMPP lokal: memakai nilai default di bawah.
// 2) Vercel/hosting: isi Environment Variables DB_HOST, DB_PORT,
//    DB_NAME, DB_USER, dan DB_PASS pada dashboard hosting.
$host = getenv('DB_HOST') ?: 'localhost';
$db   = getenv('DB_NAME') ?: 'samsat_db';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$port = getenv('DB_PORT') ?: '3306';
// DB_ENGINE: 'mysql' (default, XAMPP lokal) atau 'pgsql' (Supabase/Vercel).
$engine = getenv('DB_ENGINE') ?: 'mysql';
if ($engine === 'pgsql') {
    // Supabase pooler butuh SSL. User format: postgres.<project-ref>.
    $sslmode = getenv('DB_SSLMODE') ?: 'require';
    $dsn = "pgsql:host={$host};port={$port};dbname={$db};sslmode={$sslmode}";
} else {
    $charset = 'utf8mb4';
    $dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";
}
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    // ponytail: persistent = worker FrankenPHP pakai ulang koneksi (hemat ~480ms/hit di server jauh). Kalau muncul bug transaksi nyangkut antar request, pakai PDO pool per request dan cache angka stats Redis nanti.
    PDO::ATTR_PERSISTENT => true,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    error_log('Database connection failed: ' . $e->getMessage());
    exit('Koneksi database gagal. Periksa pengaturan DB_HOST, DB_PORT, DB_NAME, DB_USER, dan DB_PASS.');
}
