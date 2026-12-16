<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/PelangganService.php';

$db = new Database();
$conn = $db->koneksi();

$layananPelanggan = new PelangganService($conn);

$daftarPelanggan = $layananPelanggan->getSemuaPelanggan();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pelanggan - StayEase</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php require __DIR__ . '/../config/sidebar.php'; ?>

    <div class="main-content">

        <h1>Data Pelanggan</h1>

        <p>
            Daftar pelanggan yang pernah melakukan reservasi.
        </p>

        <div class="table-container">

            <table class="room-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Nomor HP</th>
                        <th>Alamat</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($daftarPelanggan): ?>

                        <?php
                        $no = 1;

                        foreach ($daftarPelanggan as $p):
                        ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($p['nama']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($p['no_hp']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($p['alamat']) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4">
                                Belum ada data pelanggan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
