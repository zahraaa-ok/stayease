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

// Mengambil kamar yang tersedia
$queryKamar = "SELECT kamar.id, kamar.nomor_kamar,
               tipe_kamar.nama_tipe, tipe_kamar.harga
               FROM kamar
               JOIN tipe_kamar ON kamar.tipe_id = tipe_kamar.id
               WHERE kamar.status = 'tersedia'
               ORDER BY kamar.nomor_kamar";

$daftarKamar = $conn->query($queryKamar)->fetchAll(PDO::FETCH_ASSOC);

// Memproses form reservasi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST["nama"]);
    $no_hp = trim($_POST["no_hp"]);
    $alamat = trim($_POST["alamat"]);
    $kamar_id = (int) $_POST["kamar_id"];
    $check_in = $_POST["check_in"];
    $check_out = $_POST["check_out"];

    try {
        if (
            $nama == "" || $no_hp == "" || $alamat == "" ||
            $kamar_id <= 0 || $check_in == "" || $check_out == ""
        ) {
            throw new Exception("Semua data wajib diisi.");
        }

        $tanggalMasuk = new DateTime($check_in);
        $tanggalKeluar = new DateTime($check_out);
        $hariIni = new DateTime("today");

        if ($tanggalMasuk < $hariIni) {
            throw new Exception("Tanggal check-in tidak boleh di masa lalu.");
        }

        if ($tanggalKeluar <= $tanggalMasuk) {
            throw new Exception("Tanggal check-out harus setelah check-in.");
        }

        $jumlahMalam = $tanggalMasuk->diff($tanggalKeluar)->days;

        $conn->beginTransaction();

        // Mengunci kamar agar tidak dipesan bersamaan
        $stmtKamar = $conn->prepare(
            "SELECT kamar.id, tipe_kamar.harga
             FROM kamar
             JOIN tipe_kamar ON kamar.tipe_id = tipe_kamar.id
             WHERE kamar.id = ? AND kamar.status = 'tersedia'
             FOR UPDATE"
        );
        $stmtKamar->execute([$kamar_id]);
        $dataKamar = $stmtKamar->fetch(PDO::FETCH_ASSOC);

        if (!$dataKamar) {
            throw new Exception("Kamar tidak tersedia.");
        }

        $totalHarga = $dataKamar["harga"] * $jumlahMalam;

        // Menyimpan data pelanggan
        $stmtPelanggan = $conn->prepare(
            "INSERT INTO pelanggan (nama, no_hp, alamat)
             VALUES (?, ?, ?)"
        );
        $stmtPelanggan->execute([$nama, $no_hp, $alamat]);

        $pelanggan_id = $conn->lastInsertId();

        // Menyimpan data reservasi
        $stmtReservasi = $conn->prepare(
            "INSERT INTO reservasi
             (pelanggan_id, kamar_id, check_in, check_out,
              total_harga, status)
             VALUES (?, ?, ?, ?, ?, 'menunggu')"
        );

        $stmtReservasi->execute([
            $pelanggan_id,
            $kamar_id,
            $check_in,
            $check_out,
            $totalHarga
        ]);

        // Mengubah status kamar
        $stmtUpdate = $conn->prepare(
            "UPDATE kamar SET status = 'dipesan' WHERE id = ?"
        );
        $stmtUpdate->execute([$kamar_id]);

        $conn->commit();

        $pesan = "Reservasi berhasil disimpan. Total harga: Rp" .
                 number_format($totalHarga, 0, ',', '.');

        // Memperbarui daftar kamar
        $stmtKamar = $conn->query($queryKamar);
        $daftarKamar = $stmtKamar->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        $pesan = "Reservasi gagal: " . $e->getMessage();
    }
}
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
    <h1>Reservasi Kamar</h1>
    <p>Silakan isi formulir pemesanan kamar hotel.</p>

    <?php if ($pesan != ""): ?>
        <p class="reservation-message">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <div class="reservation-container">
        <form method="POST">

            <label for="nama">Nama Pelanggan</label>
            <input type="text" id="nama" name="nama"
                placeholder="Masukkan nama lengkap" required>

            <label for="no_hp">Nomor HP</label>
            <input type="tel" id="no_hp" name="no_hp"
                placeholder="Masukkan nomor HP" required>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat"
                    placeholder="Masukkan alamat lengkap" required></textarea>

            <label for="kamar_id">Pilih Kamar</label>
            <select id="kamar_id" name="kamar_id" required>
                <option value="">-- Pilih Kamar --</option>

                <?php foreach ($daftarKamar as $kamar): ?>
                    <option value="<?= $kamar["id"] ?>">
                        Kamar <?= htmlspecialchars($kamar["nomor_kamar"]) ?>
                        - <?= htmlspecialchars($kamar["nama_tipe"]) ?>
                        (Rp<?= number_format($kamar["harga"], 0, ',', '.') ?>/malam)
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="check_in">Tanggal Check-in</label>
            <input type="date" id="check_in" name="check_in"
                min="<?= date('Y-m-d') ?>" required>

            <label for="check_out">Tanggal Check-out</label>
            <input type="date" id="check_out" name="check_out"
                min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>

            <button type="submit">Simpan Reservasi</button>

        </form>
    </div>
</div>

</body>
</html>
