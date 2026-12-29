<?php
require_once __DIR__ . "/../config/keamanan.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $judul = trim($_POST["judul"]);
    $penulis = trim($_POST["penulis"]);
    $penerbit = trim($_POST["penerbit"]);
    $tahun = $_POST["tahun_terbit"];
    $kategori = $_POST["kategori_id"];
    $stok = $_POST["stok"];

    $gambar = null;

    if (isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] == 0) {

        $ekstensi = strtolower(pathinfo(
            $_FILES["gambar"]["name"],
            PATHINFO_EXTENSION
        ));

        $daftarEkstensi = ["jpg", "jpeg", "png", "webp"];
        $ukuranMaksimal = 2 * 1024 * 1024;

        if (!in_array($ekstensi, $daftarEkstensi)) {
            $pesan = "Format gambar harus JPG, PNG, atau WEBP!";
        } elseif ($_FILES["gambar"]["size"] > $ukuranMaksimal) {
            $pesan = "Ukuran gambar maksimal 2 MB!";
        } elseif (!in_array(
            @getimagesize($_FILES["gambar"]["tmp_name"])["mime"] ?? "",
            ["image/jpeg", "image/png", "image/webp"]
        )) {
            $pesan = "Berkas bukan gambar yang valid!";
        } else {
            $namaGambar = uniqid("buku_") . "." . $ekstensi;
            $tujuan = __DIR__ . "/../assets/uploads/" . $namaGambar;

            if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $tujuan)) {
                $gambar = $namaGambar;
            } else {
                $pesan = "Gagal mengunggah gambar!";
            }
        }
    } elseif ($_FILES["gambar"]["error"] != 4) {
        $pesan = "Terjadi kesalahan saat mengunggah gambar!";
    }

    if ($pesan == "") {
        $query = $koneksi->prepare("
            INSERT INTO buku
            (judul, penulis, penerbit, tahun_terbit, kategori_id, stok, gambar)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $query->execute([
            $judul,
            $penulis,
            $penerbit,
            $tahun,
            $kategori,
            $stok,
            $gambar
        ]);

        header("Location: buku.php");
        exit;
    }
}

$kategori = $koneksi->query(
    "SELECT * FROM kategori ORDER BY nama_kategori"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Tambah Buku</h1>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST" enctype="multipart/form-data">
<?= csrf_field() ?>

    <label>Judul Buku</label><br>
    <input type="text" name="judul" required><br><br>

    <label>Penulis</label><br>
    <input type="text" name="penulis" required><br><br>

    <label>Penerbit</label><br>
    <input type="text" name="penerbit" required><br><br>

    <label>Tahun Terbit</label><br>
    <input type="number" name="tahun_terbit"
           min="1901" max="2155" required><br><br>

    <label>Kategori</label><br>
    <select name="kategori_id" required>
        <option value="">Pilih Kategori</option>

        <?php foreach ($kategori as $k): ?>
            <option value="<?= $k["id"] ?>">
                <?= htmlspecialchars($k["nama_kategori"]) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" min="0" required><br><br>

    <label>Gambar Sampul (maksimal 2 MB)</label><br>
    <input type="file" name="gambar"
           accept=".jpg,.jpeg,.png,.webp"><br><br>

    <button type="submit">Simpan Buku</button>

</form>

<br>
<a href="buku.php">Kembali ke Data Buku</a>

</body>
</html>
