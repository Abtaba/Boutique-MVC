<?php

class Order {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function creer($user_id, $panier, $produits) {
        $this->pdo->beginTransaction();

        $total = 0;
        foreach ($produits as $p) {
            $qte = $panier[$p['id']];
            $total += $p['prix'] * $qte;
        }

        $stmt = $this->pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
        $stmt->execute([$user_id, $total]);
        $order_id = $this->pdo->lastInsertId();

        $stmt2 = $this->pdo->prepare("
            INSERT INTO order_items (order_id, product_id, quantite, prix_unitaire)
            VALUES (?, ?, ?, ?)
        ");

        foreach ($produits as $p) {
            $qte = $panier[$p['id']];
            $stmt2->execute([$order_id, $p['id'], $qte, $p['prix']]);
        }

        $this->pdo->commit();

        return $order_id;
    }
}
