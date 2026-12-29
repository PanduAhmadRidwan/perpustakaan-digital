<?php
// Isi data database hosting di config/database.php (lihat database.contoh.php)
$cfg = is_file(__DIR__ . '/database.php')
    ? require __DIR__ . '/database.php'
    : ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'db' => 'db_perpustakaan'];

try {
    $koneksi = new PDO(
        "mysql:host={$cfg['host']};dbname={$cfg['db']};charset=utf8mb4",
        $cfg['user'],
        $cfg['pass']
    );
    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Koneksi database gagal. Silakan coba lagi nanti.');
}
