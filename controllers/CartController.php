<?php

class CartController extends BaseController {

    public function index() {
        if (!$this->isLoggedIn()) {
            $this->redirect('login');
        }

        $productModel = new Product($this->pdo);
        $orderModel = new Order($this->pdo);

        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }

        if (isset($_POST['update'])) {
            foreach ($_POST['qte'] as $produit_id => $qte) {
                $qte = (int)$qte;
                if ($qte <= 0) {
                    unset($_SESSION['panier'][$produit_id]);
                } else {
                    $_SESSION['panier'][$produit_id] = $qte;
                }
            }
            $this->setMessage('success', "Quantités mises à jour.");
            $this->redirect('cart');
        }

        if (isset($_POST['valider'])) {
            $panier = $_SESSION['panier'];

            if (empty($panier)) {
                $this->redirect('cart');
            }

            $produits = $productModel->findMany(array_keys($panier));

            foreach ($produits as $p) {
                if ($p['stock'] < $panier[$p['id']]) {
                    $this->setMessage('danger', "Stock insuffisant pour un des produits du panier.");
                    $this->redirect('cart');
                }
            }

            $order_id = $orderModel->creer($_SESSION['user_id'], $panier, $produits);

            foreach ($produits as $p) {
                $productModel->decreaseStock($p['id'], $panier[$p['id']]);
            }

            $_SESSION['panier'] = [];
            $this->setMessage('success', "Commande enregistrée avec succès. Numéro de commande : " . $order_id);
            $this->redirect('cart');
        }

        $panier = $_SESSION['panier'];
        $lignes = [];
        $total = 0;

        if (!empty($panier)) {
            $produits = $productModel->findMany(array_keys($panier));
            foreach ($produits as $p) {
                $qte = $panier[$p['id']];
                $sousTotal = $p['prix'] * $qte;
                $total += $sousTotal;
                $lignes[] = ['produit' => $p, 'qte' => $qte, 'sousTotal' => $sousTotal];
            }
        }

        $this->render('cart', [
            'lignes' => $lignes,
            'total' => $total,
        ]);
    }
}
