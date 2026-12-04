
<section class="content">

    <h1>Data Pengajuan</h1>

    <p>Daftar pengajuan pengelolaan hutan rakyat.</p>

    <?php if ($_SESSION['user']['role'] === 'pemohon'): ?>
        <a href="index.php?page=buat_pengajuan" class="btn-primary">
            + Buat Pengajuan
        </a>
    <?php endif; ?>

    <div class="table-wrapper">

        <table class="table-data">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemohon</th>
                    <th>NIK</th>
                    <th>Kabupaten</th>
                    <th>Luas Areal</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($dataPengajuan) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($dataPengajuan as $pengajuan): ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($pengajuan['name']); ?></td>
                            <td><?= htmlspecialchars($pengajuan['nik']); ?></td>
                            <td><?= htmlspecialchars($pengajuan['kabupaten']); ?></td>
                            <td><?= htmlspecialchars($pengajuan['luasArl']); ?></td>
                            <td>
                                <span class="status-label">
                                    <?= htmlspecialchars($pengajuan['status']); ?>
                                </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty-data">
                            Belum ada data pengajuan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>
