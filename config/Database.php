<?php
class Database {
    private string $host = "localhost";
    private string $dbname = "stayease";
    private string $username = "root";
    private string $password = "";

    public function koneksi(): PDO {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
        return new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
}
