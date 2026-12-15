
<?php
session_start();

require_once "../config/Database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    try {
        // Membuat koneksi database
        $database = new Database();
        $pdo = $database->koneksi();

        // Mencari akun berdasarkan email
        $stmt = $pdo->prepare("
            SELECT * FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Memeriksa password
        if ($user && password_verify($password, $user["password"])) {

            // Membuat session pengguna
            session_regenerate_id(true);

            $_SESSION["user"] = $user["nama"];
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["role"] = $user["role"];

            // Mengarahkan berdasarkan role
            if ($user["role"] == "admin") {
                header("Location: dashboard.php");
                exit;
            } elseif ($user["role"] == "pelanggan") {
                header("Location: reservasi.php");
                exit;
            }

        } else {
            $error = "Email atau password salah!";
        }

    } catch (PDOException $e) {
        $error = "Terjadi kesalahan saat menghubungkan database.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StayEase</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="login-body">

<div class="login-container">

    <h1>StayEase</h1>
    <p>Sistem Reservasi Hotel</p>

    <?php if ($error != ""): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Email</label>
        <input
            type="email"
            name="email"
            placeholder="Masukkan email"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Masukkan password"
            required
        >

        <button type="submit">Login</button>

    </form>

    <small>StayEase Hotel Management System</small>

</div>

</body>
</html>
