
<section class="content register-content">

    <h1>Login Pengguna</h1>

    <p>Masuk menggunakan akun yang sudah terdaftar.</p>

    <?php if ($pesan !== ''): ?>

        <div class="alert <?= htmlspecialchars($jenisPesan); ?>">
            <?= htmlspecialchars($pesan); ?>
        </div>

    <?php endif; ?>

    <form method="POST" action="index.php?page=login">

        <div class="form-group">
            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($email); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                required
            >
        </div>

        <button type="submit" class="btn-primary">
            Login
        </button>

    </form>

    <p class="register-link">
        Belum memiliki akun?
        <a href="index.php?page=register">Daftar di sini</a>
    </p>

</section>
