
<?php

require_once "Kamar.php";

class DeluxeRoom extends Kamar {

    public function tampilkanInfo() {
        return "Kamar Deluxe Nomor " . $this->nomor .
               " - Harga Rp" . number_format($this->harga);
    }

}
