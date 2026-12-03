
<?php

class Reservasi {

    private $namaPelanggan;
    private $hargaKamar;
    private $jumlahMalam;

    public function __construct($namaPelanggan, $hargaKamar, $jumlahMalam) {

        $this->namaPelanggan = $namaPelanggan;
        $this->hargaKamar = $hargaKamar;
        $this->jumlahMalam = $jumlahMalam;

    }

    public function hitungTotal() {

        if ($this->jumlahMalam <= 0) {
            throw new Exception("Jumlah malam harus lebih dari 0.");
        }

        return $this->hargaKamar * $this->jumlahMalam;

    }

    public function tampilkanReservasi() {

        return "Nama Pelanggan: " . $this->namaPelanggan .
               "<br>Total Harga: Rp" .
               number_format($this->hitungTotal(), 0, ',', '.');

    }

}
