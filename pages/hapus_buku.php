<?php
require_once __DIR__ . "/../config/keamanan.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Permintaan tidak valid.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID buku tidak valid.");
}

// Ambil gambar buku
$query = $koneksi->prepare("SELECT gambar FROM buku WHERE id = ?");
$query->execute([$id]);
$buku = $query->fetch(PDO::FETCH_ASSOC);

if (!$buku) {
    die("Buku tidak ditemukan.");
}

$cek = $koneksi->prepare("SELECT COUNT(*) FROM peminjaman WHERE buku_id = ?");
$cek->execute([$id]);
if ($cek->fetchColumn() > 0) {
    die('Buku tidak bisa dihapus karena punya riwayat peminjaman. <a href="buku.php">Kembali</a>');
}

// Hapus data dari database
$hapus = $koneksi->prepare("DELETE FROM buku WHERE id = ?");
$hapus->execute([$id]);

// Hapus file gambar jika ada
if (!empty($buku["gambar"])) {
    $lokasi = __DIR__ . "/../assets/uploads/" . $buku["gambar"];

    if (is_file($lokasi)) {
        unlink($lokasi);
    }
}

header("Location: buku.php");
exit;
