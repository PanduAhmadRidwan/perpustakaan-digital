<?php
require_once __DIR__ . "/../config/keamanan.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

$pesan = "";

// Proses pengembalian
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        $pesan = "ID peminjaman tidak valid.";
    } else {
        try {
            $koneksi->beginTransaction();

            $query = $koneksi->prepare("
                SELECT id, buku_id, status
                FROM peminjaman
                WHERE id = ?
                FOR UPDATE
            ");
            $query->execute([$id]);
            $pinjaman = $query->fetch(PDO::FETCH_ASSOC);

            if (!$pinjaman) {
                throw new Exception("Data peminjaman tidak ditemukan.");
            }

            if ($pinjaman["status"] !== "Dipinjam") {
                throw new Exception("Buku sudah dikembalikan.");
            }

            $update = $koneksi->prepare("
                UPDATE peminjaman
                SET status = 'Dikembalikan',
                    tanggal_dikembalikan = CURDATE()
                WHERE id = ?
            ");
            $update->execute([$id]);

            $stok = $koneksi->prepare("
                UPDATE buku SET stok = stok + 1 WHERE id = ?
            ");
            $stok->execute([$pinjaman["buku_id"]]);

            $koneksi->commit();
            $pesan = "Buku berhasil dikembalikan!";
        } catch (Exception $e) {
            if ($koneksi->inTransaction()) {
                $koneksi->rollBack();
            }
            $pesan = $e->getMessage();
        }
    }
}

// Tampilkan peminjaman yang belum dikembalikan
$query = $koneksi->query("
    SELECT
        peminjaman.id,
        anggota.nama,
        buku.judul,
        peminjaman.tanggal_pinjam,
        peminjaman.tanggal_kembali
    FROM peminjaman
    JOIN anggota ON peminjaman.anggota_id = anggota.id
    JOIN buku ON peminjaman.buku_id = buku.id
    WHERE peminjaman.status = 'Dipinjam'
    ORDER BY peminjaman.id DESC
");

$data = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Buku</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Pengembalian Buku</h1>

<p><?= htmlspecialchars($pesan) ?></p>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Batas Kembali</th>
        <th>Aksi</th>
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
                <form method="POST"
                      onsubmit="return confirm('Konfirmasi pengembalian buku?')">
<?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $row["id"] ?>">
                    <button type="submit">Kembalikan</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6">Tidak ada buku yang sedang dipinjam.</td>
        </tr>
    <?php endif; ?>
</table>

<br>
<a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
