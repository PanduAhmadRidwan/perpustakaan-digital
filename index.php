<?php
require_once __DIR__ . "/config/koneksi.php";

// Halaman publik: hanya membaca data buku, tanpa data anggota
$cari = is_string($_GET["cari"] ?? null) ? trim($_GET["cari"]) : "";
$query = $koneksi->prepare("
    SELECT buku.*, kategori.nama_kategori
    FROM buku LEFT JOIN kategori ON buku.kategori_id = kategori.id
    WHERE buku.judul LIKE ? OR buku.penulis LIKE ?
    ORDER BY buku.judul
");
$query->execute(["%$cari%", "%$cari%"]);
$buku = $query->fetchAll(PDO::FETCH_ASSOC);

function e($teks) {
    return htmlspecialchars((string) $teks);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .katalog { max-width: 900px; margin: 0 auto; }
        .daftar { list-style: none; }
        .daftar li { display: flex; gap: 16px; padding: 16px 0; border-bottom: 1px solid #ddd; }
        .sampul { width: 72px; height: 104px; object-fit: cover; flex: none; background: #1e3a5f; }
        .daftar h3 { margin: 0 0 4px; }
        .daftar p { margin-bottom: 4px; overflow-wrap: anywhere; }
    </style>
</head>
<body>
<main class="katalog">
    <h1>Katalog Perpustakaan</h1>
    <form method="GET">
        <input type="search" name="cari" value="<?= e($cari) ?>" placeholder="Cari judul atau penulis" aria-label="Cari buku">
        <button type="submit">Cari</button>
    </form>

    <?php if (!$buku): ?>
        <p>Buku tidak ditemukan. Coba kata kunci lain.</p>
    <?php endif; ?>

    <ul class="daftar">
    <?php foreach ($buku as $b): ?>
        <li>
            <?php if ($b["gambar"]): ?>
                <img class="sampul" src="assets/uploads/<?= e($b["gambar"]) ?>" alt="">
            <?php else: ?>
                <div class="sampul"></div>
            <?php endif; ?>
            <div>
                <h3><?= e($b["judul"]) ?></h3>
                <p><?= e($b["penulis"]) ?>, <?= e($b["penerbit"]) ?> (<?= e($b["tahun_terbit"]) ?>)</p>
                <p>Kategori: <?= e($b["nama_kategori"] ?? "-") ?></p>
                <p><strong><?= $b["stok"] > 0 ? "Tersedia: " . (int) $b["stok"] : "Sedang habis" ?></strong></p>
            </div>
        </li>
    <?php endforeach; ?>
    </ul>

    <p><a href="auth/login.php">Login petugas</a></p>
</main>
</body>
</html>
