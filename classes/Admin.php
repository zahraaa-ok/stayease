
<?php

require_once "Pengguna.php";

class Admin extends Pengguna {

    public function kelolaKamar() {
        return "Admin mengelola data kamar.";
    }

}
