
<?php

require_once __DIR__ . '/koneksiDB.php';

class modelPengajuan extends koneksiDB
{
    public function __construct()
    {
        $this->hubungkanDatabase();
    }

    public function tampilKabupaten()
    {
        $query = "SELECT id, kabupaten, luasAPL
                  FROM kabupaten
                  ORDER BY kabupaten ASC";

        $hasil = $this->databasenya->prepare($query);
        $hasil->execute();

        return $hasil->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tampilPengajuan($userId, $role)
    {
        $query = "SELECT
                    pengajuan.id,
                    users.name,
                    users.nik,
                    kabupaten.kabupaten,
                    pengajuan.luasArl,
                    pengajuan.sertifikat,
                    pengajuan.srtTanah,
                    pengajuan.status
                  FROM pengajuan
                  INNER JOIN users
                    ON pengajuan.user_id = users.id
                  INNER JOIN kabupaten
                    ON pengajuan.kabupaten_id = kabupaten.id";

        if ($role !== 'admin') {
            $query .= " WHERE pengajuan.user_id = :user_id";
        }

        $query .= " ORDER BY pengajuan.id DESC";

        $hasil = $this->databasenya->prepare($query);

        if ($role !== 'admin') {
            $hasil->bindValue(':user_id', $userId, PDO::PARAM_INT);
        }

        $hasil->execute();

        return $hasil->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tambahPengajuan($data)
    {
        try {

            $this->databasenya->beginTransaction();

            $queryPengajuan = "INSERT INTO pengajuan
                (user_id, kabupaten_id, luasArl, sertifikat, srtTanah, status)
                VALUES
                (:user_id, :kabupaten_id, :luasArl, :sertifikat, :srtTanah, 'Menunggu')";

            $hasilPengajuan = $this->databasenya->prepare($queryPengajuan);

            $hasilPengajuan->execute([
                ':user_id' => $data['user_id'],
                ':kabupaten_id' => $data['kabupaten_id'],
                ':luasArl' => $data['luasArl'],
                ':sertifikat' => $data['sertifikat'],
                ':srtTanah' => $data['srtTanah']
            ]);

            $pengajuanId = $this->databasenya->lastInsertId();

            $queryLahan = "INSERT INTO data_lahan
                (pengajuan_id, desa, kecamatan, jenisPohon, tahun, jumlahPohon, tinggi)
                VALUES
                (:pengajuan_id, :desa, :kecamatan, :jenisPohon, :tahun, :jumlahPohon, :tinggi)";

            $hasilLahan = $this->databasenya->prepare($queryLahan);

            $hasilLahan->execute([
                ':pengajuan_id' => $pengajuanId,
                ':desa' => $data['desa'],
                ':kecamatan' => $data['kecamatan'],
                ':jenisPohon' => $data['jenisPohon'],
                ':tahun' => $data['tahun'],
                ':jumlahPohon' => $data['jumlahPohon'],
                ':tinggi' => $data['tinggi']
            ]);

            $this->databasenya->commit();

            return true;

        } catch (PDOException $e) {

            if ($this->databasenya->inTransaction()) {
                $this->databasenya->rollBack();
            }

            throw $e;
        }
    }
}

?>
