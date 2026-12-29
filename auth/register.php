<?php
require_once __DIR__ . "/../config/keamanan.php";
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . "/../config/koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($username == "" || strlen($password) < 8) {
        $pesan = "Username wajib diisi dan password minimal 8 karakter!";
    } else {
        $cek = $koneksi->prepare(
            "SELECT id FROM users WHERE username = ?"
        );
        $cek->execute([$username]);

        if ($cek->rowCount() > 0) {
            $pesan = "Username sudah digunakan!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $simpan = $koneksi->prepare(
                "INSERT INTO users (username, password) VALUES (?, ?)"
            );

            $simpan->execute([$username, $hash]);

            $pesan = "Akun petugas berhasil dibuat.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-container">

<h2>Register Akun Perpustakaan</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">
<?= csrf_field() ?>
    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Daftar</button>


</form>

<p><a href="../pages/dashboard.php">Kembali ke Dashboard</a></p>

</div>

</body>
</html>
