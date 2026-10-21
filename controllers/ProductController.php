<?php

class ProductController extends BaseController {

    public function home() {
        $productModel = new Product($this->pdo);
        $categoryModel = new Category($this->pdo);

        $categorie_id = $_GET['category'] ?? null;
        $categories = $categoryModel->getAll();

        if ($categorie_id) {
            $produits = $productModel->getByCategory($categorie_id);
            $titre = "Produits de la catégorie sélectionnée";
        } else {
            $produits = $productModel->getAllRandom();
            $titre = "Produits proposés au hasard";
        }

        $this->render('home', [
            'categories' => $categories,
            'produits' => $produits,
            'categorie_id' => $categorie_id,
            'titre' => $titre,
        ]);
    }

    public function show() {
        $productModel = new Product($this->pdo);
        $id = $_GET['id'] ?? 0;
        $produit = $productModel->find($id);

        if (!$produit) {
            $this->render('home', [
                'categories' => (new Category($this->pdo))->getAll(),
                'produits' => [],
                'categorie_id' => null,
                'titre' => "Ce produit n'existe pas",
            ]);
            return;
        }

        if (isset($_GET['add'])) {
            if (!$this->isLoggedIn()) {
                $_SESSION['produit_en_attente'] = $produit['id'];
                $this->setMessage('warning', "Veuillez vous connecter avant d'ajouter un produit au panier.");
                $this->redirect('login');
            }

            if (!isset($_SESSION['panier'][$produit['id']])) {
                $_SESSION['panier'][$produit['id']] = 0;
            }
            $_SESSION['panier'][$produit['id']] += 1;

            $this->setMessage('success', "Le produit a été ajouté au panier.");
            $this->redirect('cart');
        }

        $this->render('product_details', [
            'produit' => $produit,
        ]);
    }
}
