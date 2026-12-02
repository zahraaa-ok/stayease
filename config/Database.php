
<?php

class Database {

    private $host = "localhost";
    private $dbname = "stayease";
    private $username = "root";
    private $password = "";

    public function koneksi() {

        try {

            $conn = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conn;

        } catch (PDOException $e) {

            die("Koneksi gagal: " . $e->getMessage());

        }
    }
}
