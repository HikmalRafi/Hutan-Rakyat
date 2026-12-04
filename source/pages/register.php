
<section class="content register-content">

    <h1>Registrasi Pengguna</h1>

    <p>Silakan isi formulir berikut untuk membuat akun pemohon.</p>

    <?php if ($pesan !== ''): ?>

        <div class="alert <?= htmlspecialchars($jenisPesan); ?>">
            <?= htmlspecialchars($pesan); ?>
        </div>

    <?php endif; ?>

    <form method="POST" action="index.php?page=register">

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= htmlspecialchars($nilaiForm['name']); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="nik">NIK</label>
            <input
                type="text"
                id="nik"
                name="nik"
                maxlength="16"
                inputmode="numeric"
                value="<?= htmlspecialchars($nilaiForm['nik']); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="telp">Nomor Telepon</label>
            <input
                type="text"
                id="telp"
                name="telp"
                value="<?= htmlspecialchars($nilaiForm['telp']); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($nilaiForm['email']); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="8"
                required
            >
        </div>

        <div class="form-group">
            <label for="konfirmasi_password">Konfirmasi Password</label>
            <input
                type="password"
                id="konfirmasi_password"
                name="konfirmasi_password"
                minlength="8"
                required
            >
        </div>

        <button type="submit" class="btn-primary">
            Daftar Sekarang
        </button>

    </form>

    <p class="register-link">
        Sudah memiliki akun?
        <a href="index.php?page=login">Login</a>
    </p>

</section>
