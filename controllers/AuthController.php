<?php

class AuthController extends BaseController {

    public function login() {
        $userModel = new User($this->pdo);
        $erreur = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $userModel->findByEmail($email);

            if ($user && $userModel->checkPassword($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['prenom'] = $user['prenom'];
                $_SESSION['role'] = $user['role'];

                if (isset($_SESSION['produit_en_attente'])) {
                    $pid = $_SESSION['produit_en_attente'];
                    if (!isset($_SESSION['panier'][$pid])) {
                        $_SESSION['panier'][$pid] = 0;
                    }
                    $_SESSION['panier'][$pid] += 1;
                    unset($_SESSION['produit_en_attente']);

                    $this->setMessage('success', "Connexion réussie. Le produit a été ajouté au panier.");
                    $this->redirect('cart');
                }

                $this->setMessage('success', "Connexion réussie.");
                $this->redirect($user['role'] === 'admin' ? 'admin_products' : 'home');
            } else {
                $erreur = "Email ou mot de passe incorrect.";
            }
        }

        $this->render('login', ['erreur' => $erreur]);
    }

    public function register() {
        $userModel = new User($this->pdo);
        $erreur = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $tel = trim($_POST['tel'] ?? '');
            $password = $_POST['password'] ?? '';
            $adresse = trim($_POST['adresse'] ?? '');

            if ($userModel->emailExists($email)) {
                $erreur = "Cet email est déjà utilisé.";
            } else {
                $userModel->create($nom, $prenom, $email, $password, $tel, $adresse);
                $this->setMessage('success', "Compte créé avec succès, vous pouvez vous connecter.");
                $this->redirect('login');
            }
        }

        $this->render('register', ['erreur' => $erreur]);
    }

    public function logout() {
        session_destroy();
        session_start();
        $this->redirect('home');
    }
}
