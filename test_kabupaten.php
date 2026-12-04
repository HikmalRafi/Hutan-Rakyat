<?php

require_once 'source/model/modelPengajuan.php';

$model = new modelPengajuan();

$data = $model->tampilKabupaten();

foreach ($data as $kabupaten) {
    echo $kabupaten['id'] . " - ";
    echo $kabupaten['kabupaten'] . " - ";
    echo $kabupaten['luasAPL'] . "<br>";
}

?>