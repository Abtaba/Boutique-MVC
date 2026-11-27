<?php

class BaseController {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    protected function isAdmin() {
        return $this->isLoggedIn() && $_SESSION['role'] === 'admin';
    }

    protected function redirect($page) {
        header("Location: index.php?page=" . $page);
        exit;
    }

    protected function setMessage($type, $texte) {
        $_SESSION['message'] = ['type' => $type, 'text' => $texte];
    }

    protected function render($vue, $donnees = []) {
        extract($donnees);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $vue . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
}
