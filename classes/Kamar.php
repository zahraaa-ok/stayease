<?php
abstract class Kamar {
    protected string $nomor;
    protected float $harga;
    public function __construct(string $nomor, float $harga) {
        $this->nomor = $nomor;
        $this->harga = $harga;
    }
    public function getNomor(): string { return $this->nomor; }
    public function getHarga(): float { return $this->harga; }
    abstract public function tampilkanInfo(): string;
}
