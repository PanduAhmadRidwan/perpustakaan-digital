<?php
require_once __DIR__ . "/../config/keamanan.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

$cari = $_GET["cari"] ?? "";

$query = $koneksi->prepare("
    SELECT * FROM anggota
    WHERE nama LIKE ? OR no_hp LIKE ?
    ORDER BY id DESC
");

$query->execute(["%$cari%", "%$cari%"]);
$anggota = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Data Anggota Perpustakaan</h1>

<a href="dashboard.php">Kembali ke Dashboard</a>
<br><br>

<a href="tambah_anggota.php">+ Tambah Anggota</a>

<h3>Cari Anggota</h3>

<form method="GET">
    <input type="text" name="cari"
        placeholder="Cari nama atau nomor HP..."
        value="<?= htmlspecialchars($cari) ?>">

    <button type="submit">Cari</button>
    <a href="anggota.php">Reset</a>

    
</form>

<br>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    <?php if (count($anggota) > 0): ?>

        <?php $no = 1; ?>

        <?php foreach ($anggota as $row): ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row["nama"]) ?></td>
            <td><?= htmlspecialchars($row["alamat"]) ?></td>
            <td><?= htmlspecialchars($row["no_hp"]) ?></td>

            <td>
                <a href="edit_anggota.php?id=<?= $row["id"] ?>">Edit</a>

                <form action="hapus_anggota.php" method="POST"
                    onsubmit="return confirm('Hapus anggota ini?')">
<?= csrf_field() ?>

                    <input type="hidden" name="id"
                        value="<?= $row["id"] ?>">

                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="5">Data anggota belum tersedia.</td>
        </tr>

    <?php endif; ?>

</table>

</body>
</html>
