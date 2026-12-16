<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Reservasi.php';

$db = new Database();
$conn = $db->koneksi();

$layananReservasi = new Reservasi($conn);

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $total = $layananReservasi->buatReservasi($_POST);

        $pesan = 'Reservasi berhasil disimpan. Total harga: Rp'
            . number_format($total, 0, ',', '.');

    } catch (Throwable $e) {

        $pesan = 'Reservasi gagal: ' . $e->getMessage();

    }
}

$daftarKamar = $layananReservasi->getKamarTersedia();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reservasi - StayEase</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <?php require __DIR__ . '/../config/sidebar.php'; ?>

    <div class="main-content">

        <h1>Reservasi Kamar</h1>

        <p>
            Silakan isi formulir pemesanan kamar hotel.
        </p>

        <?php if ($pesan !== ''): ?>

            <p class="reservation-message">
                <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
            </p>

        <?php endif; ?>

        <div class="reservation-container">

            <form method="POST" action="">

                <label for="nama">Nama Pelanggan</label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    required
                >

                <label for="no_hp">Nomor HP</label>

                <input
                    type="tel"
                    id="no_hp"
                    name="no_hp"
                    placeholder="Masukkan nomor HP"
                    required
                >

                <label for="alamat">Alamat</label>

                <textarea
                    id="alamat"
                    name="alamat"
                    placeholder="Masukkan alamat lengkap"
                    required
                ></textarea>

                <label for="kamar_id">Pilih Kamar</label>

                <select id="kamar_id" name="kamar_id" required>

                    <option value="">-- Pilih Kamar --</option>

                    <?php foreach ($daftarKamar as $kamar): ?>

                        <option value="<?= (int) $kamar['id'] ?>">

                            Kamar <?= htmlspecialchars($kamar['nomor_kamar']) ?>

                            - <?= htmlspecialchars($kamar['nama_tipe']) ?>

                            (Rp<?= number_format($kamar['harga'], 0, ',', '.') ?>/malam)

                        </option>

                    <?php endforeach; ?>

                </select>

                <label for="check_in">Tanggal Check-in</label>

                <input
                    type="date"
                    id="check_in"
                    name="check_in"
                    min="<?= date('Y-m-d') ?>"
                    required
                >

                <label for="check_out">Tanggal Check-out</label>

                <input
                    type="date"
                    id="check_out"
                    name="check_out"
                    min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                    required
                >

                <button
                    type="submit"
                    <?= count($daftarKamar) === 0 ? 'disabled' : '' ?>
                >
                    Simpan Reservasi
                </button>

                <?php if (!$daftarKamar): ?>

                    <p>Belum ada kamar yang tersedia.</p>

                <?php endif; ?>

            </form>

        </div>

    </div>

</body>
</html>
