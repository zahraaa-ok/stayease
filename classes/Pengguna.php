<?php
class Pengguna {
    protected string $nama;
    protected string $email;
    public function __construct(string $nama, string $email = '') {
        $this->nama = $nama;
        $this->email = $email;
    }
    public function getNama(): string { return $this->nama; }
    public function getEmail(): string { return $this->email; }
}
