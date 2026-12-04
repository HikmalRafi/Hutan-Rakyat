
<?php

require_once 'source/model/modelPengajuan.php';

$model = new modelPengajuan();

$data = $model->tampilPengajuan();

foreach ($data as $pengajuan) {

    echo "ID Pengajuan: " . $pengajuan['id'] . "<br>";

    echo "Nama: " . $pengajuan['name'] . "<br>";

    echo "NIK: " . $pengajuan['nik'] . "<br>";

    echo "Kabupaten: " . $pengajuan['kabupaten'] . "<br>";

    echo "Luas Areal: " . $pengajuan['luasArl'] . "<br>";

    echo "Status: " . $pengajuan['status'] . "<br>";

    echo "<hr>";
}

?>
