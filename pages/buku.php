<?php
require_once __DIR__ . "/../config/keamanan.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

// Pencarian buku
$cari = $_GET["cari"] ?? "";

$query = $koneksi->prepare("
    SELECT buku.*, kategori.nama_kategori
    FROM buku
    LEFT JOIN kategori ON buku.kategori_id = kategori.id
    WHERE buku.judul LIKE ? OR buku.penulis LIKE ?
    ORDER BY buku.id DESC
");

$query->execute(["%$cari%", "%$cari%"]);
$buku = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Data Buku Perpustakaan</h1>

<p>Selamat datang, <?= htmlspecialchars($_SESSION["username"]) ?></p>

<a href="dashboard.php">Kembali ke Dashboard</a>
<br><br>

<a href="tambah_buku.php">+ Tambah Buku</a>

<h3>Cari Buku</h3>

<form method="GET">
    <input
        type="text"
        name="cari"
        placeholder="Cari judul atau penulis..."
        value="<?= htmlspecialchars($cari) ?>"
    >
    <button type="submit">Cari</button>
    <a href="buku.php">Reset</a>
</form>

<br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Gambar</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Penerbit</th>
        <th>Tahun</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php if (count($buku) > 0): ?>
        <?php $no = 1; ?>
        <?php foreach ($buku as $row): ?>
        <tr>
            <td><?= $no++ ?></td>

            <td>
                <?php if (!empty($row["gambar"])): ?>
                    <img
                        src="../assets/uploads/<?= htmlspecialchars($row["gambar"]) ?>"
                        width="60"
                        alt="Sampul buku"
                    >
                <?php else: ?>
                    Tidak ada
                <?php endif; ?>
            </td>

            <td><?= htmlspecialchars($row["judul"]) ?></td>
            <td><?= htmlspecialchars($row["penulis"]) ?></td>
            <td><?= htmlspecialchars($row["penerbit"]) ?></td>
            <td><?= htmlspecialchars($row["tahun_terbit"]) ?></td>
            <td><?= htmlspecialchars($row["nama_kategori"] ?? "-") ?></td>
            <td><?= htmlspecialchars($row["stok"]) ?></td>

<td>
    <a href="edit_buku.php?id=<?= $row["id"] ?>">Edit</a> |

    <form action="hapus_buku.php" method="POST" style="display:inline;"
          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
<?= csrf_field() ?>

        <input type="hidden" name="id" value="<?= $row["id"] ?>">

        <button type="submit">Hapus</button>
    </form>
</td>

        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="9">Data buku belum tersedia.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>
