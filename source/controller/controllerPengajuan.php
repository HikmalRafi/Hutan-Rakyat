
<?php

require_once __DIR__ . '/../model/modelPengajuan.php';

$modelPengajuan = new modelPengajuan();

$pesan = '';
$jenisPesan = '';

$dataKabupaten = $modelPengajuan->tampilKabupaten();
$dataPengajuan = [];

function simpanDokumen($file, $namaField)
{
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload ' . $namaField . ' gagal.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException($namaField . ' maksimal berukuran 5 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $tipeDiizinkan = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png'
    ];

    if (!isset($tipeDiizinkan[$mime])) {
        throw new RuntimeException(
            $namaField . ' harus berformat PDF, JPG, atau PNG.'
        );
    }

    $folderUpload = __DIR__ . '/../../uploads/dokumen/';

    if (!is_dir($folderUpload)) {
        mkdir($folderUpload, 0755, true);
    }

    $namaFile = bin2hex(random_bytes(16)) . '.' . $tipeDiizinkan[$mime];

    if (!move_uploaded_file(
        $file['tmp_name'],
        $folderUpload . $namaFile
    )) {
        throw new RuntimeException('Gagal menyimpan ' . $namaField . '.');
    }

    return $namaFile;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page === 'buat_pengajuan') {

    $fileSertifikat = null;
    $fileSuratTanah = null;

    try {

        $kabupatenId = filter_input(
            INPUT_POST,
            'kabupaten_id',
            FILTER_VALIDATE_INT
        );

        $luasArl = trim($_POST['luasArl'] ?? '');

        $desa = trim($_POST['desa'] ?? '');
        $kecamatan = trim($_POST['kecamatan'] ?? '');
        $jenisPohon = trim($_POST['jenisPohon'] ?? '');
        $tahun = trim($_POST['tahun'] ?? '');
        $jumlahPohon = trim($_POST['jumlahPohon'] ?? '');
        $tinggi = trim($_POST['tinggi'] ?? '');

        if (
            !$kabupatenId ||
            $luasArl === '' ||
            $desa === '' ||
            $kecamatan === '' ||
            $jenisPohon === '' ||
            $tahun === '' ||
            $jumlahPohon === '' ||
            $tinggi === ''
        ) {
            throw new RuntimeException('Semua kolom wajib diisi.');
        }

        if (!ctype_digit($tahun) || (int)$tahun < 1900 || (int)$tahun > (int)date('Y')) {
            throw new RuntimeException('Tahun penanaman tidak valid.');
        }

        if (!ctype_digit($jumlahPohon) || (int)$jumlahPohon < 1) {
            throw new RuntimeException('Jumlah pohon harus berupa angka positif.');
        }

        if (!is_numeric($tinggi) || (float)$tinggi <= 0) {
            throw new RuntimeException('Tinggi pohon harus berupa angka positif.');
        }

        $kabupatenValid = false;

        foreach ($dataKabupaten as $kabupaten) {
            if ((int)$kabupaten['id'] === $kabupatenId) {
                $kabupatenValid = true;
                break;
            }
        }

        if (!$kabupatenValid) {
            throw new RuntimeException('Kabupaten yang dipilih tidak valid.');
        }

        $fileSertifikat = simpanDokumen(
            $_FILES['sertifikat'] ?? null,
            'Sertifikat'
        );

        $fileSuratTanah = simpanDokumen(
            $_FILES['srtTanah'] ?? null,
            'Surat tanah'
        );

        $data = [
            'user_id' => $_SESSION['user']['id'],
            'kabupaten_id' => $kabupatenId,
            'luasArl' => $luasArl,
            'sertifikat' => $fileSertifikat,
            'srtTanah' => $fileSuratTanah,
            'desa' => $desa,
            'kecamatan' => $kecamatan,
            'jenisPohon' => $jenisPohon,
            'tahun' => $tahun,
            'jumlahPohon' => $jumlahPohon,
            'tinggi' => $tinggi
        ];

        $modelPengajuan->tambahPengajuan($data);

        $pesan = 'Pengajuan berhasil disimpan.';
        $jenisPesan = 'success';

    } catch (RuntimeException $e) {

        $pesan = $e->getMessage();
        $jenisPesan = 'error';

    } catch (PDOException $e) {

        $pesan = 'Terjadi kesalahan saat menyimpan pengajuan.';
        $jenisPesan = 'error';

    } finally {

        // Menghapus file jika penyimpanan database tidak berhasil
        if ($jenisPesan !== 'success') {

            $folderUpload = __DIR__ . '/../../uploads/dokumen/';

            if ($fileSertifikat && is_file($folderUpload . $fileSertifikat)) {
                unlink($folderUpload . $fileSertifikat);
            }

            if ($fileSuratTanah && is_file($folderUpload . $fileSuratTanah)) {
                unlink($folderUpload . $fileSuratTanah);
            }
        }
    }
}

if ($page === 'pengajuan') {

    $dataPengajuan = $modelPengajuan->tampilPengajuan(
        $_SESSION['user']['id'],
        $_SESSION['user']['role']
    );
}

?>
