
<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - StayEase</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>StayEase</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="kamar.php">Data Kamar</a>
    <a href="reservasi.php">Reservasi</a>
    <a href="pembayaran.php">Pembayaran</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">
    <h1>Dashboard</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION["user"]) ?>!</p>

    <div class="cards">
        <div class="card">
            <h3>Total Kamar</h3>
            <h2>4</h2>
        </div>

        <div class="card">
            <h3>Total Reservasi</h3>
            <h2>0</h2>
        </div>

        <div class="card">
            <h3>Total Pelanggan</h3>
            <h2>0</h2>
        </div>
    </div>

    <h2>Selamat Datang di StayEase</h2>
    <p>Kelola kamar hotel, reservasi pelanggan,
       dan pembayaran melalui satu sistem.</p>
</div>

</body>
</html>
