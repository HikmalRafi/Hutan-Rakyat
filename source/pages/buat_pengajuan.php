
<section class="content">

    <h1>Formulir Pengajuan</h1>

    <p>Lengkapi informasi lahan dan dokumen persyaratan berikut.</p>

    <?php if ($pesan !== ''): ?>
        <div class="alert <?= htmlspecialchars($jenisPesan); ?>">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <form
        method="POST"
        action="index.php?page=buat_pengajuan"
        enctype="multipart/form-data"
    >

        <h3>Identitas Pemohon</h3>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input
                type="text"
                value="<?= htmlspecialchars($_SESSION['user']['name']); ?>"
                readonly
            >
        </div>

        <h3>Informasi Pengajuan</h3>

        <div class="form-group">
            <label for="kabupaten_id">Kabupaten</label>

            <select id="kabupaten_id" name="kabupaten_id" required>
                <option value="">-- Pilih Kabupaten --</option>

                <?php foreach ($dataKabupaten as $kabupaten): ?>
                    <option value="<?= (int)$kabupaten['id']; ?>">
                        <?= htmlspecialchars($kabupaten['kabupaten']); ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-group">
            <label for="luasArl">Luas Areal</label>
            <input
                type="text"
                id="luasArl"
                name="luasArl"
                placeholder="Contoh: 2 hektar"
                required
            >
        </div>

        <div class="form-group">
            <label for="sertifikat">Upload Sertifikat</label>
            <input
                type="file"
                id="sertifikat"
                name="sertifikat"
                accept=".pdf,.jpg,.jpeg,.png"
                required
            >
            <small>Format PDF, JPG, PNG. Maksimal 5 MB.</small>
        </div>

        <div class="form-group">
            <label for="srtTanah">Upload Surat Tanah</label>
            <input
                type="file"
                id="srtTanah"
                name="srtTanah"
                accept=".pdf,.jpg,.jpeg,.png"
                required
            >
            <small>Format PDF, JPG, PNG. Maksimal 5 MB.</small>
        </div>

        <h3>Informasi Detail Lahan</h3>

        <div class="form-group">
            <label for="desa">Desa</label>
            <input type="text" id="desa" name="desa" required>
        </div>

        <div class="form-group">
            <label for="kecamatan">Kecamatan</label>
            <input type="text" id="kecamatan" name="kecamatan" required>
        </div>

        <div class="form-group">
            <label for="jenisPohon">Jenis Pohon</label>
            <input type="text" id="jenisPohon" name="jenisPohon" required>
        </div>

        <div class="form-group">
            <label for="tahun">Tahun Penanaman</label>
            <input
                type="number"
                id="tahun"
                name="tahun"
                min="1900"
                max="<?= date('Y'); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="jumlahPohon">Jumlah Pohon</label>
            <input
                type="number"
                id="jumlahPohon"
                name="jumlahPohon"
                min="1"
                required
            >
        </div>

        <div class="form-group">
            <label for="tinggi">Tinggi Pohon (meter)</label>
            <input
                type="number"
                id="tinggi"
                name="tinggi"
                min="0.1"
                step="0.1"
                required
            >
        </div>

        <button type="submit" class="btn-primary">
            Kirim Pengajuan
        </button>

    </form>

</section>
