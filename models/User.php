<?php

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function emailExists($email) {
        return $this->findByEmail($email) !== false;
    }

    public function create($nom, $prenom, $email, $password, $tel, $adresse) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("
            INSERT INTO users (nom, prenom, email, password, tel, adresse_livraison, role)
            VALUES (?, ?, ?, ?, ?, ?, 'client')
        ");
        $stmt->execute([$nom, $prenom, $email, $hash, $tel, $adresse]);
        return $this->pdo->lastInsertId();
    }

    public function checkPassword($plainPassword, $hash) {
        return password_verify($plainPassword, $hash);
    }
}
