
<?php

require_once "classes/StandardRoom.php";
require_once "classes/DeluxeRoom.php";
require_once "classes/SuiteRoom.php";

$kamar1 = new StandardRoom("101", 350000);
$kamar2 = new DeluxeRoom("201", 550000);
$kamar3 = new SuiteRoom("301", 900000);

$daftarKamar = [$kamar1, $kamar2, $kamar3];

foreach ($daftarKamar as $kamar) {
    echo $kamar->tampilkanInfo() . "<br>";
}

?>
