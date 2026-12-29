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
    die("ID anggota tidak valid.");
}

$query = $koneksi->prepare("SELECT id FROM anggota WHERE id = ?");
$query->execute([$id]);

if (!$query->fetch()) {
    die("Anggota tidak ditemukan.");
}

$cek = $koneksi->prepare("SELECT COUNT(*) FROM peminjaman WHERE anggota_id = ?");
$cek->execute([$id]);
if ($cek->fetchColumn() > 0) {
    die('Anggota tidak bisa dihapus karena punya riwayat peminjaman. <a href="anggota.php">Kembali</a>');
}

$hapus = $koneksi->prepare("DELETE FROM anggota WHERE id = ?");
$hapus->execute([$id]);

header("Location: anggota.php");
exit;
