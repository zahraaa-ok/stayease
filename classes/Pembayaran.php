
<?php

require_once __DIR__ . "/../interfaces/PembayaranInterface.php";
require_once __DIR__ . "/../interfaces/RefundInterface.php";

class Pembayaran implements PembayaranInterface, RefundInterface {

    public function prosesBayar(float $jumlah): string {

        return "Pembayaran sebesar Rp" .
               number_format($jumlah, 0, ',', '.') .
               " berhasil diproses.";

    }

    public function prosesRefund(float $jumlah): string {

        return "Refund sebesar Rp" .
               number_format($jumlah, 0, ',', '.') .
               " berhasil diproses.";

    }

}
