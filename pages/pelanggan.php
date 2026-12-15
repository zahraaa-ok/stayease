<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->koneksi();

// Mengambil data pelanggan dan jumlah reservasi
$query = "
    SELECT
        p.id,
        p.nama,
        p.no_hp,
        p.alamat,
        COUNT(r.id) AS jumlah_reservasi
    FROM pelanggan p
    LEFT JOIN reservasi r ON p.id = r.pelanggan_id
    GROUP BY p.id, p.nama, p.no_hp, p.alamat
    ORDER BY p.id DESC
";

$stmt = $conn->prepare($query);
$stmt->execute();

$daftarPelanggan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - StayEase</title>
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
    <h1>Data Pelanggan</h1>
    <p>Informasi pelanggan StayEase.</p>

    <div class="table-container">
        <table class="room-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pelanggan</th>
                    <th>Nomor HP</th>
                    <th>Alamat</th>
                    <th>Jumlah Reservasi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($daftarPelanggan) > 0): ?>
                    <?php $no = 1; ?>

                    <?php foreach ($daftarPelanggan as $pelanggan): ?>
                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars($pelanggan["nama"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($pelanggan["no_hp"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($pelanggan["alamat"]) ?>
                            </td>

                            <td>
                                <?= $pelanggan["jumlah_reservasi"] ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="5">Belum ada data pelanggan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
