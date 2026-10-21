<?php
class Database {
    private $host = "localhost";
    private $dbname = "Controle3";
    private $user = "root";
    private $pass = "";
    private $pdo;

    public function getConnection() {
        if ($this->pdo === null) {
            try {
                $this->pdo = new PDO(
                    "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                    $this->user,
                    $this->pass
                );
                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Erreur de connexion a la base de donnees : " . $e->getMessage());
            }
        }
        return $this->pdo;
    }
}
