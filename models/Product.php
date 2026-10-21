<?php

class Product {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllRandom() {
        return $this->pdo->query("SELECT * FROM products ORDER BY RAND()")->fetchAll();
    }

    public function getByCategory($categorie_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE categorie_id = ? ORDER BY id");
        $stmt->execute([$categorie_id]);
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, c.nom as categorie_nom
            FROM products p
            JOIN categories c ON p.categorie_id = c.id
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findMany($ids) {
        if (empty($ids)) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        return $stmt->fetchAll();
    }

    public function getAllWithCategorie() {
        return $this->pdo->query("
            SELECT p.*, c.nom as categorie_nom
            FROM products p
            JOIN categories c ON p.categorie_id = c.id
            ORDER BY p.id DESC
        ")->fetchAll();
    }

    public function create($categorie_id, $designation, $prix, $stock, $image, $description) {
        $stmt = $this->pdo->prepare("
            INSERT INTO products (categorie_id, designation, prix, stock, image, description)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$categorie_id, $designation, $prix, $stock, $image, $description]);
        return $this->pdo->lastInsertId();
    }

    public function decreaseStock($id, $qte) {
        $stmt = $this->pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $stmt->execute([$qte, $id]);
    }
}
