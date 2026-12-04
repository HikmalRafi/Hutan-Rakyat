
<?php

require_once 'source/model/modelPengajuan.php';

$pengajuan = new modelPengajuan();

if ($pengajuan->databasenya) {
    echo "Model Pengajuan berhasil terhubung ke database!";
}

?>
