
<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Login sementara untuk pengujian tampilan
    if ($email == "kelompok4@stayease.com" && $password == "kelompok4") {
        $_SESSION["user"] = "Administrator";
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - StayEase</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body">

<div class="login-container">
    <h1>StayEase</h1>
    <p>Sistem Reservasi Hotel</p>

    <?php if ($error != ""): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email"
               placeholder="Masukkan email" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Masukkan password" required>

        <button type="submit">Login</button>
    </form>

    <small>StayEase Hotel Management System</small>
</div>

</body>
</html>
