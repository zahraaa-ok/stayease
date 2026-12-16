<?php
class Laporan {
    private PDO $conn;
    public function __construct(PDO $conn) { $this->conn = $conn; }
    public function getRingkasan(): array {
        return [
            'totalKamar' => (int)$this->conn->query('SELECT COUNT(*) FROM kamar')->fetchColumn(),
            'totalPelanggan' => (int)$this->conn->query('SELECT COUNT(*) FROM pelanggan')->fetchColumn(),
            'totalReservasi' => (int)$this->conn->query('SELECT COUNT(*) FROM reservasi')->fetchColumn(),
            'totalPendapatan' => (float)$this->conn->query("SELECT COALESCE(SUM(jumlah),0) FROM pembayaran WHERE status='berhasil'")->fetchColumn()
        ];
    }
    public function getDaftarReservasi(): array {
        $sql = 'SELECT r.id, p.nama, k.nomor_kamar, r.check_in, r.check_out, r.total_harga, r.status FROM reservasi r JOIN pelanggan p ON r.pelanggan_id=p.id JOIN kamar k ON r.kamar_id=k.id ORDER BY r.id DESC';
        return $this->conn->query($sql)->fetchAll();
    }
}
