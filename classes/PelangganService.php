<?php
class PelangganService {
    private PDO $conn;
    public function __construct(PDO $conn) { $this->conn = $conn; }
    public function getSemuaPelanggan(): array {
        return $this->conn->query('SELECT id, nama, no_hp, alamat FROM pelanggan ORDER BY id DESC')->fetchAll();
    }
}
