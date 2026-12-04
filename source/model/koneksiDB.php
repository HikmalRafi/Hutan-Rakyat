
<?php

class koneksiDB
{
    public $databasenya;

    public function __construct()
    {

    }

    public function hubungkanDatabase()
    {
        try {
            $this->databasenya = new PDO(
                "mysql:host=localhost;dbname=db_hutan_rakyat;charset=utf8mb4",
                "hutan_user",
                "HutanRakyat2026!"
            );

            $this->databasenya->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return true;

        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }
}

?>
