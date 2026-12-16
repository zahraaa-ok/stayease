<?php
require_once __DIR__ . '/../interfaces/PembayaranInterface.php';
require_once __DIR__ . '/../interfaces/RefundInterface.php';
class Pembayaran implements PembayaranInterface, RefundInterface {
    private PDO $conn;
    public function __construct(PDO $conn) { $this->conn = $conn; }

    public function getReservasiMenunggu(): array {
        $sql = "SELECT r.id, p.nama, k.nomor_kamar, r.total_harga, r.check_in, r.check_out
                FROM reservasi r JOIN pelanggan p ON r.pelanggan_id=p.id
                JOIN kamar k ON r.kamar_id=k.id WHERE r.status='menunggu' ORDER BY r.id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function prosesPembayaran(int $reservasiId, string $metode): float {
        $metodeValid = ['Transfer Bank', 'E-Wallet', 'Tunai'];
        if ($reservasiId <= 0 || !in_array($metode, $metodeValid, true)) throw new InvalidArgumentException('Data pembayaran tidak valid.');
        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare('SELECT id, total_harga, status FROM reservasi WHERE id=? FOR UPDATE');
            $stmt->execute([$reservasiId]);
            $r = $stmt->fetch();
            if (!$r || $r['status'] !== 'menunggu') throw new RuntimeException('Reservasi tidak ditemukan atau sudah dibayar.');
            $stmt = $this->conn->prepare("INSERT INTO pembayaran (reservasi_id, metode, jumlah, status) VALUES (?, ?, ?, 'berhasil')");
            $stmt->execute([$reservasiId, $metode, $r['total_harga']]);
            $stmt = $this->conn->prepare("UPDATE reservasi SET status='dikonfirmasi' WHERE id=?");
            $stmt->execute([$reservasiId]);
            $this->conn->commit();
            return (float)$r['total_harga'];
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) $this->conn->rollBack();
            throw $e;
        }
    }

    public function getRiwayat(): array {
        $sql = 'SELECT pb.id, p.nama, pb.metode, pb.jumlah, pb.status FROM pembayaran pb JOIN reservasi r ON pb.reservasi_id=r.id JOIN pelanggan p ON r.pelanggan_id=p.id ORDER BY pb.id DESC';
        return $this->conn->query($sql)->fetchAll();
    }
    public function prosesBayar(float $jumlah): string {
        return 'Pembayaran sebesar Rp' . number_format($jumlah, 0, ',', '.') . ' berhasil diproses.';
    }
    public function prosesRefund(float $jumlah): string {
        return 'Simulasi refund sebesar Rp' . number_format($jumlah, 0, ',', '.') . '.';
    }
}
