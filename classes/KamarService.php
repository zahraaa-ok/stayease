<?php
class KamarService {
    private PDO $conn;
    public function __construct(PDO $conn) { $this->conn = $conn; }
    public function getSemuaKamar(): array {
        $sql = 'SELECT k.*, tk.nama_tipe, tk.harga, tk.fasilitas FROM kamar k JOIN tipe_kamar tk ON k.tipe_id=tk.id ORDER BY k.nomor_kamar ASC';
        return $this->conn->query($sql)->fetchAll();
    }
}
