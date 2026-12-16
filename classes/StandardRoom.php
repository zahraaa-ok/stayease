<?php
require_once __DIR__ . '/Kamar.php';
class StandardRoom extends Kamar {
    public function tampilkanInfo(): string {
        return "Kamar Standard Nomor " . $this->nomor . " - Harga Rp" . number_format($this->harga, 0, ',', '.');
    }
}
