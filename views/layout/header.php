<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP Boutique Simple</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?page=home">
            TP Boutique
        </a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php?page=home">Accueil</a>
            <a class="nav-link" href="index.php?page=cart">Panier (<?php echo isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0; ?>)</a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a class="nav-link" href="index.php?page=admin_products">Admin</a>
            <?php endif; ?>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="nav-link">Bonjour <?php echo e($_SESSION['prenom']); ?></span>
                <a class="nav-link" href="index.php?page=logout">Deconnexion</a>
            <?php else: ?>
                <a class="nav-link" href="index.php?page=login">Connexion</a>
                <a class="nav-link" href="index.php?page=register">Inscription</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container my-4">

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['message']['type']; ?> alert-dismissible fade show">
        <?php echo $_SESSION['message']['text']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>
