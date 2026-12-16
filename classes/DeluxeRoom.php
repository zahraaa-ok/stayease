<?php
require_once __DIR__ . '/Kamar.php';
class DeluxeRoom extends Kamar {
    public function tampilkanInfo(): string {
        return "Kamar Deluxe Nomor " . $this->nomor . " - Harga Rp" . number_format($this->harga, 0, ',', '.');
    }
}
