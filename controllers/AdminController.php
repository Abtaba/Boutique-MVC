<?php

class AdminController extends BaseController {

    public function products() {
        if (!$this->isAdmin()) {
            $this->redirect('home');
        }

        $productModel = new Product($this->pdo);
        $produits = $productModel->getAllWithCategorie();

        $this->render('admin/products', ['produits' => $produits]);
    }

    public function addProduct() {
        if (!$this->isAdmin()) {
            $this->redirect('home');
        }

        $categoryModel = new Category($this->pdo);
        $productModel = new Product($this->pdo);
        $categories = $categoryModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $designation = trim($_POST['designation'] ?? '');
            $categorie_id = $_POST['categorie_id'] ?? '';
            $prix = $_POST['prix'] ?? 0;
            $stock = $_POST['stock'] ?? 0;
            $image = trim($_POST['image'] ?? '');
            $description = trim($_POST['description'] ?? '');

            $productModel->create($categorie_id, $designation, $prix, $stock, $image, $description);

            $this->setMessage('success', "Produit ajouté avec succès.");
            $this->redirect('admin_products');
        }

        $this->render('admin/add_product', ['categories' => $categories]);
    }
}
