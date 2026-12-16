<?php
require_once __DIR__ . '/Pengguna.php';
class Admin extends Pengguna {
    public function kelolaKamar(): string { return "Admin mengelola data kamar."; }
}

