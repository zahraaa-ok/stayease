
<?php

require_once "Kamar.php";

class StandardRoom extends Kamar {

    public function tampilkanInfo() {
        return "Kamar Standard Nomor " . $this->nomor .
               " - Harga Rp" . number_format($this->harga);
    }

}
