<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->koneksi();

// Mengambil data kamar dan tipe kamar
$query = "SELECT kamar.*, tipe_kamar.nama_tipe,
          tipe_kamar.harga, tipe_kamar.fasilitas
          FROM kamar
          JOIN tipe_kamar
          ON kamar.tipe_id = tipe_kamar.id
          ORDER BY kamar.nomor_kamar ASC";

$stmt = $conn->prepare($query);
$stmt->execute();

$daftarKamar = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kamar - StayEase</title>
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
    <h1>Daftar Kamar</h1>
    <p>Informasi kamar yang tersedia di hotel StayEase.</p>

    <div class="table-container">
        <table class="room-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Kamar</th>
                    <th>Tipe Kamar</th>
                    <th>Harga / Malam</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($daftarKamar) > 0): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($daftarKamar as $kamar): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($kamar["nomor_kamar"]) ?></td>
                            <td><?= htmlspecialchars($kamar["nama_tipe"]) ?></td>
                            <td>
                                Rp<?= number_format(
                                    $kamar["harga"], 0, ',', '.'
                                ) ?>
                            </td>
                            <td><?= htmlspecialchars($kamar["fasilitas"]) ?></td>
                            <td>
                                <span class="status">
                                    <?= htmlspecialchars($kamar["status"]) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">Belum ada data kamar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
