<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Pembayaran.php';

$db = new Database();
$conn = $db->koneksi();

$layananPembayaran = new Pembayaran($conn);

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $total = $layananPembayaran->prosesPembayaran(
            (int) ($_POST['reservasi_id'] ?? 0),
            $_POST['metode'] ?? ''
        );

        $pesan = 'Pembayaran berhasil dicatat! Total: Rp'
            . number_format($total, 0, ',', '.');

    } catch (Throwable $e) {

        $pesan = 'Pembayaran gagal: ' . $e->getMessage();

    }
}

$daftarReservasi = $layananPembayaran->getReservasiMenunggu();

$riwayat = $layananPembayaran->getRiwayat();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pembayaran - StayEase</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php require __DIR__ . '/../config/sidebar.php'; ?>

    <div class="main-content">

        <h1>Pembayaran</h1>

        <p>
            Kelola pembayaran reservasi pelanggan StayEase.
        </p>

        <?php if ($pesan !== ''): ?>

            <p class="reservation-message">
                <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
            </p>

        <?php endif; ?>

        <div class="reservation-container">

            <h2>Form Pembayaran</h2>

            <form method="POST">

                <label for="reservasi_id">
                    Pilih Reservasi
                </label>

                <select id="reservasi_id" name="reservasi_id" required>

                    <option value="">-- Pilih Reservasi --</option>

                    <?php foreach ($daftarReservasi as $r): ?>

                        <option value="<?= (int) $r['id'] ?>">

                            Reservasi #<?= (int) $r['id'] ?>

                            - <?= htmlspecialchars($r['nama']) ?>

                            - Kamar <?= htmlspecialchars($r['nomor_kamar']) ?>

                            - Rp<?= number_format($r['total_harga'], 0, ',', '.') ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <label for="metode">
                    Metode Pembayaran
                </label>

                <select id="metode" name="metode" required>

                    <option value="">-- Pilih Metode --</option>
                    <option>Transfer Bank</option>
                    <option>E-Wallet</option>
                    <option>Tunai</option>

                </select>

                <button
                    type="submit"
                    <?= count($daftarReservasi) === 0 ? 'disabled' : '' ?>
                >
                    Proses Pembayaran
                </button>

            </form>

        </div>

        <div class="table-container">

            <h2>Riwayat Pembayaran</h2>

            <table class="room-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pelanggan</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($riwayat): ?>

                        <?php
                        $no = 1;

                        foreach ($riwayat as $bayar):
                        ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($bayar['nama']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($bayar['metode']) ?>
                                </td>

                                <td>
                                    Rp<?= number_format($bayar['jumlah'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($bayar['status']) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5">
                                Belum ada pembayaran.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
