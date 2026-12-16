
<?php

// Memanggil file konfigurasi dan class
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Laporan.php';

// Membuat koneksi database
$db = new Database();
$conn = $db->koneksi();

// Membuat objek Laporan
$laporan = new Laporan($conn);

// Mengambil data ringkasan dashboard
$ringkasan = $laporan->getRingkasan();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - StayEase</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <!-- Memanggil Sidebar -->
    <?php require __DIR__ . '/../config/sidebar.php'; ?>

    <!-- Konten Utama -->
    <div class="main-content">

        <h1>Dashboard</h1>

        <p>
            Selamat datang,
            <?= htmlspecialchars($_SESSION['user']) ?>!
        </p>

        <!-- Kartu Ringkasan -->
        <div class="cards">

            <div class="card">
                <h3>Total Kamar</h3>
                <h2><?= $ringkasan['totalKamar'] ?></h2>
            </div>

            <div class="card">
                <h3>Total Reservasi</h3>
                <h2><?= $ringkasan['totalReservasi'] ?></h2>
            </div>

            <div class="card">
                <h3>Total Pelanggan</h3>
                <h2><?= $ringkasan['totalPelanggan'] ?></h2>
            </div>

        </div>

        <!-- Informasi Aplikasi -->
        <h2>Selamat Datang di StayEase</h2>

        <p>
            Kelola kamar hotel, reservasi pelanggan,
            dan pembayaran melalui satu sistem.
        </p>

    </div>

</body>
</html>
