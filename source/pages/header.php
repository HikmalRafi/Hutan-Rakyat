
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengelolaan Hutan Rakyat</title>

    <link rel="stylesheet" href="source/lib/css/style.css">
</head>

<body>

    <nav class="navbar">

        <div class="container navbar-inner">

            <h2>Hutan Rakyat</h2>

            <div class="menu">

                <a href="index.php?page=home">Beranda</a>

                <?php if (isset($_SESSION['user'])): ?>

                    <a href="index.php?page=pengajuan">Data Pengajuan</a>

                    <span class="user-name">
                        <?= htmlspecialchars($_SESSION['user']['name']); ?>
                    </span>

                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <span class="role-label">Admin</span>
                    <?php else: ?>
                        <span class="role-label">Pemohon</span>
                    <?php endif; ?>

                    <a href="index.php?page=logout">Logout</a>

                <?php else: ?>

                    <a href="index.php?page=login">Login</a>
                    <a href="index.php?page=register">Registrasi</a>

                <?php endif; ?>

            </div>

        </div>

    </nav>

    <main class="container">
