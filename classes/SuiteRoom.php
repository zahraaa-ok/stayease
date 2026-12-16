<?php
require_once __DIR__ . '/Kamar.php';
class SuiteRoom extends Kamar {
    public function tampilkanInfo(): string {
        return "Kamar Suite Nomor " . $this->nomor . " - Harga Rp" . number_format($this->harga, 0, ',', '.');
    }
}
