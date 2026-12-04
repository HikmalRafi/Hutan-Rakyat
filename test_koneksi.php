
<?php

require_once 'source/model/koneksiDB.php';

$database = new koneksiDB();

if ($database->hubungkanDatabase()) {
    echo "Koneksi database berhasil!";
}

?>
