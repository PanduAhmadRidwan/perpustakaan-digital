<?php
require_once __DIR__ . "/../config/keamanan.php";
require_once __DIR__ . "/../config/koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $query = $koneksi->prepare(
        "SELECT * FROM users WHERE username = ?"
    );
    $query->execute([$username]);

    $user = $query->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        header("Location: ../pages/dashboard.php");
        exit;
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Login Perpustakaan</h2>

<div class="auth-container">

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">
<?= csrf_field() ?>
    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<p><a href="../index.php">Kembali ke Katalog</a></p>

</div>

</body>
</html>
