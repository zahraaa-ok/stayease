
<?php

abstract class Kamar {

    protected $nomor;
    protected $harga;

    public function __construct($nomor, $harga) {
        $this->nomor = $nomor;
        $this->harga = $harga;
    }

    public function getNomor() {
        return $this->nomor;
    }

    public function getHarga() {
        return $this->harga;
    }

    abstract public function tampilkanInfo();

}
