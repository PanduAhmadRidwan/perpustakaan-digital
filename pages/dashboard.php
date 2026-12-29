<?php
require_once __DIR__ . "/../config/keamanan.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}


require_once __DIR__ . "/../config/koneksi.php";

// Menghitung jumlah buku
$totalBuku = $koneksi->query(
    "SELECT COUNT(*) FROM buku"
)->fetchColumn();

// Menghitung jumlah anggota
$totalAnggota = $koneksi->query(
    "SELECT COUNT(*) FROM anggota"
)->fetchColumn();

// Menghitung buku yang sedang dipinjam
$totalDipinjam = $koneksi->query(
    "SELECT COUNT(*) FROM peminjaman WHERE status = 'Dipinjam'"
)->fetchColumn();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-container">

    <div class="dashboard-header">
        <h1>Perpustakaan Digital</h1>
        <p>Selamat datang, <?= htmlspecialchars($_SESSION["username"]) ?>!</p>
    </div>

<div class="dashboard-stats">

    <div class="stat-card">
        <h3>Total Buku</h3>
        <p><?= $totalBuku ?></p>
    </div>

    <div class="stat-card">
        <h3>Total Anggota</h3>
        <p><?= $totalAnggota ?></p>
    </div>

    <div class="stat-card">
        <h3>Sedang Dipinjam</h3>
        <p><?= $totalDipinjam ?></p>
    </div>

</div>

    <h2>Menu Aplikasi</h2>

    <div class="dashboard-menu">

        <div class="menu-card">
            <h3>Data Buku</h3>
            <p>Kelola data buku perpustakaan.</p>
            <a href="buku.php">Buka Data Buku</a>
        </div>

        <div class="menu-card">
            <h3>Laporan Perpustakaan</h3>
            <p>Lihat dan cetak laporan transaksi.</p>
            <a href="laporan.php">Buka Laporan</a>
        </div>
        

        <div class="menu-card">
            <h3>Data Anggota</h3>
            <p>Kelola data anggota perpustakaan.</p>
            <a href="anggota.php">Buka Data Anggota</a>
        </div>

        <div class="menu-card">
            <h3>Peminjaman Buku</h3>
            <p>Catat transaksi peminjaman buku.</p>
            <a href="peminjaman.php">Buka Peminjaman</a>
        </div>

        <div class="menu-card">
            <h3>Pengembalian Buku</h3>
            <p>Kelola pengembalian buku.</p>
            <a href="pengembalian.php">Buka Pengembalian</a>
        </div>

        <div class="menu-card">
            <h3>Riwayat Peminjaman</h3>
            <p>Lihat seluruh transaksi perpustakaan.</p>
            <a href="riwayat_peminjaman.php">Buka Riwayat</a>
        </div>

        <div class="menu-card">
            <h3>Akun Petugas</h3>
            <p>Tambahkan akun untuk petugas baru.</p>
            <a href="../auth/register.php">Tambah Petugas</a>
        </div>

        <div class="menu-card">
            <h3>Keluar Aplikasi</h3>
            <p>Keluar dari akun perpustakaan.</p>
            <a href="../auth/logout.php">Logout</a>
        </div>

    </div>

</div>

</body>
</html>
