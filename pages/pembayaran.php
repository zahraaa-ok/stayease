<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->koneksi();

$pesan = "";

// Mengambil reservasi yang belum dibayar
$queryReservasi = "
    SELECT r.id, p.nama, k.nomor_kamar,
           r.total_harga, r.check_in, r.check_out
    FROM reservasi r
    JOIN pelanggan p ON r.pelanggan_id = p.id
    JOIN kamar k ON r.kamar_id = k.id
    WHERE r.status = 'menunggu'
    ORDER BY r.id DESC
";

$daftarReservasi = $conn->query($queryReservasi)
                        ->fetchAll(PDO::FETCH_ASSOC);

// Memproses pembayaran
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reservasi_id = (int) $_POST["reservasi_id"];
    $metode = $_POST["metode"];

    $metodeValid = ["Transfer Bank", "E-Wallet", "Tunai"];

    try {
        if ($reservasi_id <= 0 || !in_array($metode, $metodeValid, true)) {
            throw new Exception("Data pembayaran tidak valid.");
        }

        $conn->beginTransaction();

        // Memeriksa reservasi
        $stmt = $conn->prepare("
            SELECT id, total_harga, status
            FROM reservasi
            WHERE id = ?
            FOR UPDATE
        ");
        $stmt->execute([$reservasi_id]);

        $reservasi = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reservasi || $reservasi["status"] != "menunggu") {
            throw new Exception("Reservasi tidak ditemukan atau sudah dibayar.");
        }

        // Menyimpan pembayaran
        $stmtBayar = $conn->prepare("
            INSERT INTO pembayaran
            (reservasi_id, metode, jumlah, status)
            VALUES (?, ?, ?, 'berhasil')
        ");

        $stmtBayar->execute([
            $reservasi_id,
            $metode,
            $reservasi["total_harga"]
        ]);

        // Mengubah status reservasi
        $stmtUpdate = $conn->prepare("
            UPDATE reservasi
            SET status = 'dikonfirmasi'
            WHERE id = ?
        ");

        $stmtUpdate->execute([$reservasi_id]);

        $conn->commit();

        $pesan = "Pembayaran berhasil dicatat! Total: Rp" .
            number_format($reservasi["total_harga"], 0, ',', '.');

        // Memperbarui daftar reservasi
        $daftarReservasi = $conn->query($queryReservasi)
                                ->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        $pesan = "Pembayaran gagal: " . $e->getMessage();
    }
}

// Mengambil riwayat pembayaran
$queryRiwayat = "
    SELECT pb.id, p.nama, pb.metode,
           pb.jumlah, pb.status
    FROM pembayaran pb
    JOIN reservasi r ON pb.reservasi_id = r.id
    JOIN pelanggan p ON r.pelanggan_id = p.id
    ORDER BY pb.id DESC
";

$riwayat = $conn->query($queryRiwayat)
                ->fetchAll(PDO::FETCH_ASSOC);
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
    <h1>Pembayaran</h1>
    <p>Kelola pembayaran reservasi pelanggan StayEase.</p>

    <?php if ($pesan != ""): ?>
        <p class="reservation-message">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <div class="reservation-container">
        <h2>Form Pembayaran</h2>

        <form method="POST">

            <label>Pilih Reservasi</label>
            <select name="reservasi_id" required>
                <option value="">-- Pilih Reservasi --</option>

                <?php foreach ($daftarReservasi as $r): ?>
                    <option value="<?= $r["id"] ?>">
                        Reservasi #<?= $r["id"] ?>
                        - <?= htmlspecialchars($r["nama"]) ?>
                        - Kamar <?= htmlspecialchars($r["nomor_kamar"]) ?>
                        - Rp<?= number_format($r["total_harga"], 0, ',', '.') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Metode Pembayaran</label>
            <select name="metode" required>
                <option value="">-- Pilih Metode --</option>
                <option value="Transfer Bank">Transfer Bank</option>
                <option value="E-Wallet">E-Wallet</option>
                <option value="Tunai">Tunai</option>
            </select>

            <button type="submit">Proses Pembayaran</button>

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
                <?php if (count($riwayat) > 0): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($riwayat as $bayar): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($bayar["nama"]) ?></td>
                            <td><?= htmlspecialchars($bayar["metode"]) ?></td>
                            <td>
                                Rp<?= number_format($bayar["jumlah"], 0, ',', '.') ?>
                            </td>
                            <td><?= htmlspecialchars($bayar["status"]) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">Belum ada pembayaran.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
