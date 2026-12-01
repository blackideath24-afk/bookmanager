<?php

class Database
{
    private string $host = 'TU_HOST_MYSQL';
    private string $dbname = 'TU_BASE_DE_DATOS';
    private string $user = 'TU_USUARIO';
    private string $password = 'TU_PASSWORD';
    private string $charset = 'utf8mb4';
    private ?PDO $conn = null;

    public function getConnection(): PDO
    {
        if ($this->conn !== null) {
            return $this->conn;
        }

        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->conn = new PDO($dsn, $this->user, $this->password, $options);
            return $this->conn;
        } catch (PDOException $e) {
            die('Error de conexión a la base de datos: ' . htmlspecialchars($e->getMessage()));
        }
    }
}