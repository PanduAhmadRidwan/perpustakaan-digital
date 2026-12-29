<?php
require_once __DIR__ . "/../config/keamanan.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"]);
    $alamat = trim($_POST["alamat"]);
    $no_hp = trim($_POST["no_hp"]);

    if ($nama == "" || $alamat == "" || $no_hp == "") {
        $pesan = "Semua data wajib diisi!";
    } else {

        $query = $koneksi->prepare("
            INSERT INTO anggota (nama, alamat, no_hp)
            VALUES (?, ?, ?)
        ");

        $query->execute([$nama, $alamat, $no_hp]);

        header("Location: anggota.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Tambah Anggota</h1>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">
<?= csrf_field() ?>

    <label>Nama Anggota</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" required></textarea><br><br>

    <label>Nomor HP</label><br>
    <input type="text" name="no_hp" required><br><br>

    <button type="submit">Simpan Anggota</button>

</form>

<br>
<a href="anggota.php">Kembali</a>

</body>
</html>
