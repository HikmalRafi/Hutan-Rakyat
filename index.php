
<?php

session_start();

$page = $_GET['page'] ?? 'home';

$halamanLogin = [
    'pengajuan',
    'buat_pengajuan'
];

// Proteksi halaman yang memerlukan login
if (
    in_array($page, $halamanLogin, true) &&
    !isset($_SESSION['user'])
) {
    header('Location: index.php?page=login');
    exit;
}

// Hanya pemohon yang boleh membuat pengajuan
if (
    $page === 'buat_pengajuan' &&
    $_SESSION['user']['role'] !== 'pemohon'
) {
    header('Location: index.php?page=pengajuan');
    exit;
}

// Pengguna yang sudah login tidak perlu membuka login/register
if (
    isset($_SESSION['user']) &&
    in_array($page, ['login', 'register'], true)
) {
    header('Location: index.php?page=home');
    exit;
}

// Controller
if (in_array($page, ['pengajuan', 'buat_pengajuan'], true)) {

    require_once __DIR__ . '/source/controller/controllerPengajuan.php';

} elseif ($page === 'register') {

    require_once __DIR__ . '/source/controller/controllerRegister.php';

} elseif ($page === 'login') {

    require_once __DIR__ . '/source/controller/controllerLogin.php';

} elseif ($page === 'logout') {

    require_once __DIR__ . '/source/controller/controllerLogout.php';
    exit;
}

// Daftar halaman
$halamanTersedia = [
    'home' => 'source/pages/home.php',
    'pengajuan' => 'source/pages/pengajuan.php',
    'buat_pengajuan' => 'source/pages/buat_pengajuan.php',
    'register' => 'source/pages/register.php',
    'login' => 'source/pages/login.php'
];

include __DIR__ . '/source/pages/header.php';

if (array_key_exists($page, $halamanTersedia)) {

    include __DIR__ . '/' . $halamanTersedia[$page];

} else {

    echo '<section class="content">';
    echo '<h1>404 - Halaman Tidak Ditemukan</h1>';
    echo '<p>Halaman yang kamu cari tidak tersedia.</p>';
    echo '</section>';

}

include __DIR__ . '/source/pages/footer.php';

?>
