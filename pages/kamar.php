<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/KamarService.php';

$db = new Database();
$conn = $db->koneksi();

$layananKamar = new KamarService($conn);

$daftarKamar = $layananKamar->getSemuaKamar();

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

    <?php require __DIR__ . '/../config/sidebar.php'; ?>

    <div class="main-content">

        <h1>Daftar Kamar</h1>

        <p>
            Informasi kamar yang tersedia di hotel StayEase.
        </p>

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

                    <?php if ($daftarKamar): ?>

                        <?php
                        $no = 1;

                        foreach ($daftarKamar as $k):
                        ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($k['nomor_kamar']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($k['nama_tipe']) ?>
                                </td>

                                <td>
                                    Rp<?= number_format($k['harga'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($k['fasilitas'] ?? '-') ?>
                                </td>

                                <td>
                                    <span class="status">
                                        <?= htmlspecialchars($k['status']) ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">
                                Belum ada data kamar.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
