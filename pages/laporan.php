<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Laporan.php';

$db = new Database();
$conn = $db->koneksi();

$laporan = new Laporan($conn);

$ringkasan = $laporan->getRingkasan();
$daftarReservasi = $laporan->getDaftarReservasi();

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

    <!-- Memanggil Sidebar -->
    <?php require __DIR__ . '/../config/sidebar.php'; ?>

    <!-- Konten Utama -->
    <div class="main-content">

        <h1>Laporan Hotel</h1>

        <p>
            Ringkasan aktivitas dan pendapatan hotel StayEase.
        </p>

        <!-- Kartu Ringkasan -->
        <div class="cards">

            <div class="card">
                <h3>Total Kamar</h3>
                <h2><?= $ringkasan['totalKamar'] ?></h2>
            </div>

            <div class="card">
                <h3>Total Pelanggan</h3>
                <h2><?= $ringkasan['totalPelanggan'] ?></h2>
            </div>

            <div class="card">
                <h3>Total Reservasi</h3>
                <h2><?= $ringkasan['totalReservasi'] ?></h2>
            </div>

            <div class="card">
                <h3>Total Pendapatan</h3>
                <h2>
                    Rp<?= number_format($ringkasan['totalPendapatan'], 0, ',', '.') ?>
                </h2>
            </div>

        </div>

        <!-- Tabel Riwayat Reservasi -->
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

                    <?php if ($daftarReservasi): ?>

                        <?php
                        $no = 1;

                        foreach ($daftarReservasi as $r):
                        ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($r['nama']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($r['nomor_kamar']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($r['check_in']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($r['check_out']) ?>
                                </td>

                                <td>
                                    Rp<?= number_format($r['total_harga'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($r['status']) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7">
                                Belum ada data reservasi.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
