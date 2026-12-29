<?php
require_once __DIR__ . "/../config/keamanan.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/koneksi.php";

$id = $_GET["id"] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    die("ID anggota tidak valid.");
}

$query = $koneksi->prepare("SELECT * FROM anggota WHERE id = ?");
$query->execute([$id]);
$anggota = $query->fetch(PDO::FETCH_ASSOC);

if (!$anggota) {
    die("Anggota tidak ditemukan.");
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"]);
    $alamat = trim($_POST["alamat"]);
    $no_hp = trim($_POST["no_hp"]);

    if ($nama === "") {
        $pesan = "Nama tidak boleh kosong!";
    } else {
        $update = $koneksi->prepare(
            "UPDATE anggota SET nama = ?, alamat = ?, no_hp = ? WHERE id = ?"
        );

        $update->execute([$nama, $alamat, $no_hp, $id]);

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
    <title>Edit Anggota</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Edit Data Anggota</h1>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">
<?= csrf_field() ?>
    <label>Nama Anggota</label><br>
    <input type="text" name="nama"
        value="<?= htmlspecialchars($anggota["nama"]) ?>" required>
    <br><br>

    <label>Alamat</label><br>
    <textarea name="alamat"><?= htmlspecialchars($anggota["alamat"]) ?></textarea>
    <br><br>

    <label>No HP</label><br>
    <input type="text" name="no_hp"
        value="<?= htmlspecialchars($anggota["no_hp"]) ?>">
    <br><br>

    <button type="submit">Simpan Perubahan</button>
</form>

<br>
<a href="anggota.php">Kembali</a>

</body>
</html>
