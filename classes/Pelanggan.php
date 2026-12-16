<?php
require_once __DIR__ . '/Pengguna.php';
class Pelanggan extends Pengguna {
    public function pesanKamar(): string { return "Pelanggan melakukan pemesanan kamar."; }
}
