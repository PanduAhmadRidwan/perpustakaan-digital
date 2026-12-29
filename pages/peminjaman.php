<?php
require_once __DIR__ . "/../config/keamanan.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

$pesan = "";

// Proses peminjaman
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $anggota_id = filter_input(INPUT_POST, "anggota_id", FILTER_VALIDATE_INT);
    $buku_id = filter_input(INPUT_POST, "buku_id", FILTER_VALIDATE_INT);

    if (!$anggota_id || !$buku_id) {
        $pesan = "Pilih anggota dan buku terlebih dahulu.";
    } else {
        try {
            $koneksi->beginTransaction();

            // Periksa anggota
            $cekAnggota = $koneksi->prepare(
                "SELECT id FROM anggota WHERE id = ?"
            );
            $cekAnggota->execute([$anggota_id]);

            // Periksa stok buku
            $cekBuku = $koneksi->prepare(
                "SELECT stok FROM buku WHERE id = ? FOR UPDATE"
            );
            $cekBuku->execute([$buku_id]);
            $buku = $cekBuku->fetch(PDO::FETCH_ASSOC);

            if (!$cekAnggota->fetch()) {
                throw new Exception("Anggota tidak ditemukan.");
            }

            if (!$buku) {
                throw new Exception("Buku tidak ditemukan.");
            }

            if ($buku["stok"] < 1) {
                throw new Exception("Stok buku habis.");
            }

            // Simpan peminjaman
            $simpan = $koneksi->prepare("
                INSERT INTO peminjaman
                (anggota_id, buku_id, tanggal_pinjam, tanggal_kembali, status)
                VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'Dipinjam')
            ");
            $simpan->execute([$anggota_id, $buku_id]);

            // Kurangi stok
            $update = $koneksi->prepare(
                "UPDATE buku SET stok = stok - 1 WHERE id = ?"
            );
            $update->execute([$buku_id]);

            $koneksi->commit();
            $pesan = "Peminjaman berhasil disimpan!";
        } catch (Exception $e) {
            if ($koneksi->inTransaction()) {
                $koneksi->rollBack();
            }
            $pesan = $e->getMessage();
        }
    }
}

// Ambil data anggota dan buku
$anggota = $koneksi->query(
    "SELECT id, nama FROM anggota ORDER BY nama"
)->fetchAll(PDO::FETCH_ASSOC);

$buku = $koneksi->query(
    "SELECT id, judul, stok FROM buku WHERE stok > 0 ORDER BY judul"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Peminjaman Buku</h1>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">
<?= csrf_field() ?>

    <label>Pilih Anggota</label><br>
    <select name="anggota_id" required>
        <option value="">-- Pilih Anggota --</option>
        <?php foreach ($anggota as $a): ?>
            <option value="<?= $a["id"] ?>">
                <?= htmlspecialchars($a["nama"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Pilih Buku</label><br>
    <select name="buku_id" required>
        <option value="">-- Pilih Buku --</option>
        <?php foreach ($buku as $b): ?>
            <option value="<?= $b["id"] ?>">
                <?= htmlspecialchars($b["judul"]) ?>
                (Stok: <?= $b["stok"] ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <button type="submit">Pinjam Buku</button>

</form>

<br>
<a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
