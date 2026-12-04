
<?php

require_once __DIR__ . '/../model/modelUser.php';

$modelUser = new modelUser();

$pesan = '';
$jenisPesan = '';

$nilaiForm = [
    'name' => '',
    'email' => '',
    'telp' => '',
    'nik' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telp = trim($_POST['telp'] ?? '');
    $nik = trim($_POST['nik'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasiPassword = $_POST['konfirmasi_password'] ?? '';

    $nilaiForm = [
        'name' => $name,
        'email' => $email,
        'telp' => $telp,
        'nik' => $nik
    ];

    if (
        $name === '' ||
        $email === '' ||
        $telp === '' ||
        $nik === '' ||
        $password === '' ||
        $konfirmasiPassword === ''
    ) {
        $pesan = 'Semua kolom wajib diisi.';
        $jenisPesan = 'error';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = 'Format email tidak valid.';
        $jenisPesan = 'error';

    } elseif (!preg_match('/^[0-9]{16}$/', $nik)) {

        $pesan = 'NIK harus terdiri dari 16 digit angka.';
        $jenisPesan = 'error';

    } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $telp)) {

        $pesan = 'Format nomor telepon tidak valid.';
        $jenisPesan = 'error';

    } elseif (strlen($password) < 8) {

        $pesan = 'Password minimal harus 8 karakter.';
        $jenisPesan = 'error';

    } elseif ($password !== $konfirmasiPassword) {

        $pesan = 'Konfirmasi password tidak cocok.';
        $jenisPesan = 'error';

    } else {

        try {

            $userDuplikat = $modelUser->cekEmailAtauNIK(
                $email,
                $nik
            );

            if ($userDuplikat) {

                if ($userDuplikat['email'] === $email) {
                    $pesan = 'Email sudah terdaftar.';
                } else {
                    $pesan = 'NIK sudah terdaftar.';
                }

                $jenisPesan = 'error';

            } else {

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $dataUser = [
                    'name' => $name,
                    'email' => $email,
                    'password' => $passwordHash,
                    'telp' => $telp,
                    'nik' => $nik
                ];

                $modelUser->tambahUser($dataUser);

                $pesan = 'Registrasi berhasil! Akun kamu sudah dibuat.';
                $jenisPesan = 'success';

                $nilaiForm = [
                    'name' => '',
                    'email' => '',
                    'telp' => '',
                    'nik' => ''
                ];
            }

        } catch (PDOException $e) {

            $pesan = 'Terjadi kesalahan saat menyimpan data.';
            $jenisPesan = 'error';
        }
    }
}

?>
