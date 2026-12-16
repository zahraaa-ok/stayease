<?php
class Reservasi {
    private PDO $conn;
    public function __construct(PDO $conn) { $this->conn = $conn; }

    public function getKamarTersedia(): array {
        $sql = "SELECT k.id, k.nomor_kamar, tk.nama_tipe, tk.harga
                FROM kamar k JOIN tipe_kamar tk ON k.tipe_id = tk.id
                WHERE k.status = 'tersedia' ORDER BY k.nomor_kamar";
        return $this->conn->query($sql)->fetchAll();
    }

    public function buatReservasi(array $data): float {
        $nama = trim($data['nama'] ?? '');
        $noHp = trim($data['no_hp'] ?? '');
        $alamat = trim($data['alamat'] ?? '');
        $kamarId = (int)($data['kamar_id'] ?? 0);
        $checkIn = $data['check_in'] ?? '';
        $checkOut = $data['check_out'] ?? '';
        if ($nama === '' || $noHp === '' || $alamat === '' || $kamarId <= 0 || $checkIn === '' || $checkOut === '') {
            throw new InvalidArgumentException('Semua data wajib diisi.');
        }
        try {
            $masuk = new DateTime($checkIn);
            $keluar = new DateTime($checkOut);
            $hariIni = new DateTime('today');
        } catch (Exception $e) {
            throw new InvalidArgumentException('Format tanggal tidak valid.');
        }
        if ($masuk < $hariIni) throw new InvalidArgumentException('Tanggal check-in tidak boleh di masa lalu.');
        if ($keluar <= $masuk) throw new InvalidArgumentException('Tanggal check-out harus setelah check-in.');
        $malam = (int)$masuk->diff($keluar)->days;

        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare("SELECT k.id, tk.harga FROM kamar k JOIN tipe_kamar tk ON k.tipe_id=tk.id WHERE k.id=? AND k.status='tersedia' FOR UPDATE");
            $stmt->execute([$kamarId]);
            $kamar = $stmt->fetch();
            if (!$kamar) throw new RuntimeException('Kamar tidak tersedia. Silakan pilih kamar lain.');
            $total = (float)$kamar['harga'] * $malam;

            $stmt = $this->conn->prepare('INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)');
            $stmt->execute([$nama, $noHp, $alamat]);
            $pelangganId = (int)$this->conn->lastInsertId();

            $stmt = $this->conn->prepare("INSERT INTO reservasi (pelanggan_id, kamar_id, check_in, check_out, total_harga, status) VALUES (?, ?, ?, ?, ?, 'menunggu')");
            $stmt->execute([$pelangganId, $kamarId, $checkIn, $checkOut, $total]);

            $stmt = $this->conn->prepare("UPDATE kamar SET status='dipesan' WHERE id=?");
            $stmt->execute([$kamarId]);
            $this->conn->commit();
            return $total;
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) $this->conn->rollBack();
            throw $e;
        }
    }
}
