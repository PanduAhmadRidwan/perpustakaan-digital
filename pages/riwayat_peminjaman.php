<?php
require_once __DIR__ . "/../config/keamanan.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

$cari = $_GET["cari"] ?? "";

$query = $koneksi->prepare("
    SELECT
        peminjaman.id,
        anggota.nama,
        buku.judul,
        peminjaman.tanggal_pinjam,
        peminjaman.tanggal_kembali,
        peminjaman.tanggal_dikembalikan,
        peminjaman.status
    FROM peminjaman
    JOIN anggota ON peminjaman.anggota_id = anggota.id
    JOIN buku ON peminjaman.buku_id = buku.id
    WHERE anggota.nama LIKE ?
       OR buku.judul LIKE ?
    ORDER BY peminjaman.id DESC
");

$query->execute(["%$cari%", "%$cari%"]);
$data = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Riwayat Peminjaman Buku</h1>

<a href="dashboard.php">Kembali ke Dashboard</a>

<h3>Cari Riwayat</h3>

<form method="GET">
    <input
        type="text"
        name="cari"
        placeholder="Cari nama anggota atau judul buku"
        value="<?= htmlspecialchars($cari) ?>"
    >
    <button type="submit">Cari</button>
    <a href="riwayat_peminjaman.php">Reset</a>
</form>

<br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Batas Kembali</th>
        <th>Tanggal Dikembalikan</th>
        <th>Status</th>
    </tr>

    <?php if (count($data) > 0): ?>
        <?php $no = 1; ?>
        <?php foreach ($data as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row["nama"]) ?></td>
            <td><?= htmlspecialchars($row["judul"]) ?></td>
            <td><?= htmlspecialchars($row["tanggal_pinjam"]) ?></td>
            <td><?= htmlspecialchars($row["tanggal_kembali"]) ?></td>
            <td>
                <?= htmlspecialchars($row["tanggal_dikembalikan"] ?? "-") ?>
            </td>
            <td><?= htmlspecialchars($row["status"]) ?></td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="7">Belum ada riwayat peminjaman.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>
