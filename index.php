
<?php

require_once "classes/Reservasi.php";
require_once "classes/Pembayaran.php";

try {

    $reservasi = new Reservasi("Andi", 350000, 3);

    echo "<h3>Detail Reservasi StayEase</h3>";
    echo $reservasi->tampilkanReservasi();

    echo "<br><br>";

    $pembayaran = new Pembayaran();

    echo $pembayaran->prosesBayar(
        $reservasi->hitungTotal()
    );

    echo "<br>";

    echo $pembayaran->prosesRefund(1050000);

} catch (Exception $e) {

    echo "Terjadi kesalahan: " . $e->getMessage();

}

?>
