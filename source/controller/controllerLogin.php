
<?php

require_once __DIR__ . '/../model/modelUser.php';

$modelUser = new modelUser();

$pesan = '';
$jenisPesan = '';

$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {

        $pesan = 'Email dan password wajib diisi.';
        $jenisPesan = 'error';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = 'Format email tidak valid.';
        $jenisPesan = 'error';

    } else {

        try {

            $user = $modelUser->loginUser($email);

            if ($user && password_verify($password, $user['password'])) {

                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];

                header('Location: index.php?page=home');
                exit;

            } else {

                $pesan = 'Email atau password salah.';
                $jenisPesan = 'error';
            }

        } catch (PDOException $e) {

            $pesan = 'Terjadi kesalahan saat memproses login.';
            $jenisPesan = 'error';
        }
    }
}

?>
