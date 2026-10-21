CREATE DATABASE IF NOT EXISTS Controle3;
USE Controle3;

CREATE TABLE categories (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    tel VARCHAR(10),
    adresse_livraison TEXT,
    role ENUM('client','admin') NOT NULL DEFAULT 'client'
);

CREATE TABLE products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    categorie_id INT(11) NOT NULL,
    designation VARCHAR(150) NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    stock INT(11) NOT NULL DEFAULT 0,
    image VARCHAR(255),
    description TEXT,
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

CREATE TABLE orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantite INT(11) NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO categories (id, nom) VALUES
(1, 'Electroménager'),
(2, 'Livres'),
(3, 'Produits cosmétiques'),
(4, 'Vêtements');

INSERT INTO users (id, nom, prenom, email, password, tel, adresse_livraison, role) VALUES
(1, 'Abdennour', 'Haoul', 'admin@example.com', '$2y$10$zd7VecR6i5Tr/YNMFjhCiOoA7RCM0450fqowsTHUBVam2oHLtcicC', '0613137933', 'Adresse', 'admin'); -- admin123

INSERT INTO products (id, categorie_id, designation, prix, stock, image, description) VALUES
(1, 1, 'Machine à laver 7kg', 3499.00, 7, 'assets/images/produits/machine-laver.svg', 'Machine à laver 7kg, plusieurs programmes de lavage.'),
(2, 1, 'Réfrigérateur double porte', 5299.00, 5, 'assets/images/produits/refrigerateur.svg', 'Réfrigérateur double porte, grande capacité.'),
(3, 1, 'Mixeur électrique', 399.00, 20, 'assets/images/produits/mixeur.svg', 'Mixeur électrique puissant pour la cuisine.'),
(4, 4, 'Veste homme', 449.00, 12, 'assets/images/produits/veste.svg', 'Veste homme, coupe moderne, plusieurs tailles.'),
(5, 4, 'Robe femme', 399.00, 10, 'assets/images/produits/robe.svg', 'Robe femme élégante pour toutes occasions.'),
(6, 4, 'Baskets sport', 599.00, 15, 'assets/images/produits/baskets.svg', 'Baskets sport confortables, semelle renforcée.'),
(7, 2, 'Livre PHP 8 débutant', 180.00, 24, 'assets/images/produits/livre-php.svg', 'Apprendre les bases de PHP 8 pas à pas.'),
(8, 2, 'Livre MySQL pratique', 160.00, 18, 'assets/images/produits/livre-mysql.svg', 'Les fondamentaux de MySQL avec exemples pratiques.'),
(9, 2, 'Livre JavaScript essentiel', 190.00, 14, 'assets/images/produits/livre-js.svg', 'Introduction progressive au langage JavaScript côté client.'),
(10, 3, 'Crème hydratante', 89.00, 30, 'assets/images/produits/creme.svg', 'Crème hydratante pour le visage, toutes peaux.'),
(11, 3, 'Shampooing doux', 65.00, 39, 'assets/images/produits/shampooing.svg', 'Shampooing doux usage quotidien.'),
(12, 3, 'Parfum floral', 299.00, 9, 'assets/images/produits/parfum.svg', 'Parfum floral, tenue longue durée.');
