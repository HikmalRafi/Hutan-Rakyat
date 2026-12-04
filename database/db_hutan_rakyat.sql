
-- Database: Sistem Informasi Pengelolaan Hutan Rakyat

USE db_hutan_rakyat;

-- 1. Tabel users
CREATE TABLE users (
    id BIGINT(20) NOT NULL AUTO_INCREMENT,
    name VARCHAR(191) NOT NULL,
    email VARCHAR(191) NOT NULL,
    password VARCHAR(191) NOT NULL,
    telp VARCHAR(191) NOT NULL,
    nik VARCHAR(191) NOT NULL,

    PRIMARY KEY (id),
    UNIQUE KEY unique_email (email),
    UNIQUE KEY unique_nik (nik)
) ENGINE=InnoDB;

-- 2. Tabel kabupaten
CREATE TABLE kabupaten (
    id BIGINT(20) NOT NULL AUTO_INCREMENT,
    kabupaten VARCHAR(191) NOT NULL,
    luasAPL INT(11),

    PRIMARY KEY (id)
) ENGINE=InnoDB;

-- 3. Tabel pengajuan
CREATE TABLE pengajuan (
    id BIGINT(20) NOT NULL AUTO_INCREMENT,
    user_id BIGINT(20) NOT NULL,
    kabupaten_id BIGINT(20) NOT NULL,
    luasArl VARCHAR(191),
    sertifikat VARCHAR(191),
    srtTanah VARCHAR(191),
    status VARCHAR(191),

    PRIMARY KEY (id),

    CONSTRAINT fk_pengajuan_user
        FOREIGN KEY (user_id)
        REFERENCES users(id),

    CONSTRAINT fk_pengajuan_kabupaten
        FOREIGN KEY (kabupaten_id)
        REFERENCES kabupaten(id)
) ENGINE=InnoDB;

-- 4. Tabel data_lahan
CREATE TABLE data_lahan (
    pengajuan_id BIGINT(20) NOT NULL,
    sertifikat VARCHAR(191),
    desa VARCHAR(191),
    kecamatan VARCHAR(191),
    jenisPohon VARCHAR(191),
    tahun VARCHAR(191),
    jumlahPohon VARCHAR(191),
    tinggi VARCHAR(191),

    INDEX idx_pengajuan_id (pengajuan_id),

    CONSTRAINT fk_lahan_pengajuan
        FOREIGN KEY (pengajuan_id)
        REFERENCES pengajuan(id)
) ENGINE=InnoDB;
