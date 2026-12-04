
<?php

require_once __DIR__ . '/koneksiDB.php';

class modelUser extends koneksiDB
{
    public function __construct()
    {
        $this->hubungkanDatabase();
    }

    public function cekEmailAtauNIK($email, $nik)
    {
        $query = "SELECT email, nik FROM users
                  WHERE email = :email OR nik = :nik";

        $hasil = $this->databasenya->prepare($query);

        $hasil->execute([
            ':email' => $email,
            ':nik' => $nik
        ]);

        return $hasil->fetch(PDO::FETCH_ASSOC);
    }

    public function tambahUser($data)
    {
        $query = "INSERT INTO users
                  (name, email, password, telp, nik)
                  VALUES
                  (:name, :email, :password, :telp, :nik)";

        $hasil = $this->databasenya->prepare($query);

        return $hasil->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':password' => $data['password'],
            ':telp' => $data['telp'],
            ':nik' => $data['nik']
        ]);
    }

    public function loginUser($email)
    {
        $query = "SELECT id, name, email, password, role
                  FROM users
                  WHERE email = :email
                  LIMIT 1";

        $hasil = $this->databasenya->prepare($query);

        $hasil->execute([
            ':email' => $email
        ]);

        return $hasil->fetch(PDO::FETCH_ASSOC);
    }
}

?>
