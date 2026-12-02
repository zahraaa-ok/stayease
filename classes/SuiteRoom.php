
<?php

require_once "Kamar.php";

class SuiteRoom extends Kamar {

    public function tampilkanInfo() {
        return "Kamar Suite Nomor " . $this->nomor .
               " - Harga Rp" . number_format($this->harga);
    }

}
