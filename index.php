<?php
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/Functions.php';

require_once __DIR__ . '/models/Category.php';
require_once __DIR__ . '/models/Product.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Order.php';

require_once __DIR__ . '/controllers/BaseController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/CartController.php';
require_once __DIR__ . '/controllers/AdminController.php';

$database = new Database();
$pdo = $database->getConnection();

$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'home':
        (new ProductController($pdo))->home();
        break;

    case 'product':
        (new ProductController($pdo))->show();
        break;

    case 'login':
        (new AuthController($pdo))->login();
        break;

    case 'register':
        (new AuthController($pdo))->register();
        break;

    case 'logout':
        (new AuthController($pdo))->logout();
        break;

    case 'cart':
        (new CartController($pdo))->index();
        break;

    case 'admin_products':
        (new AdminController($pdo))->products();
        break;

    case 'admin_add_product':
        (new AdminController($pdo))->addProduct();
        break;

    default:
        (new ProductController($pdo))->home();
}
