<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->koneksi();

// Menghitung total kamar
$totalKamar = $conn->query(
    "SELECT COUNT(*) FROM kamar"
)->fetchColumn();

// Menghitung total pelanggan
$totalPelanggan = $conn->query(
    "SELECT COUNT(*) FROM pelanggan"
)->fetchColumn();

// Menghitung total reservasi
$totalReservasi = $conn->query(
    "SELECT COUNT(*) FROM reservasi"
)->fetchColumn();

// Menghitung total pendapatan dari pembayaran berhasil
$totalPendapatan = $conn->query(
    "SELECT COALESCE(SUM(jumlah), 0)
     FROM pembayaran
     WHERE status = 'berhasil'"
)->fetchColumn();

// Mengambil riwayat reservasi
$query = "
    SELECT
        r.id,
        p.nama,
        k.nomor_kamar,
        r.check_in,
        r.check_out,
        r.total_harga,
        r.status
    FROM reservasi r
    JOIN pelanggan p ON r.pelanggan_id = p.id
    JOIN kamar k ON r.kamar_id = k.id
    ORDER BY r.id DESC
";

$stmt = $conn->prepare($query);
$stmt->execute();

$daftarReservasi = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - StayEase</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>StayEase</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="kamar.php">Data Kamar</a>
    <a href="reservasi.php">Reservasi</a>
    <a href="pembayaran.php">Pembayaran</a>
    <a href="pelanggan.php">Pelanggan</a>
    <a href="laporan.php">Laporan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">

    <h1>Laporan Hotel</h1>
    <p>Ringkasan aktivitas dan pendapatan hotel StayEase.</p>

    <div class="cards">

        <div class="card">
            <h3>Total Kamar</h3>
            <h2><?= $totalKamar ?></h2>
        </div>

        <div class="card">
            <h3>Total Pelanggan</h3>
            <h2><?= $totalPelanggan ?></h2>
        </div>

        <div class="card">
            <h3>Total Reservasi</h3>
            <h2><?= $totalReservasi ?></h2>
        </div>

        <div class="card">
            <h3>Total Pendapatan</h3>
            <h2>
                Rp<?= number_format($totalPendapatan, 0, ',', '.') ?>
            </h2>
        </div>

    </div>

    <div class="table-container">

        <h2>Riwayat Reservasi</h2>

        <table class="room-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pelanggan</th>
                    <th>Kamar</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($daftarReservasi) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($daftarReservasi as $r): ?>
                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars($r["nama"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($r["nomor_kamar"]) ?>
                            </td>

                            <td><?= htmlspecialchars($r["check_in"]) ?></td>

                            <td><?= htmlspecialchars($r["check_out"]) ?></td>

                            <td>
                                Rp<?= number_format(
                                    $r["total_harga"], 0, ',', '.'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($r["status"]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7">Belum ada data reservasi.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
