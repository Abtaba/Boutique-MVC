<div class="row">
    <div class="col-md-3 mb-4">
        <div class="list-group">
            <span class="list-group-item list-group-item-primary fw-bold">Categories</span>
            <a href="index.php?page=home" class="list-group-item list-group-item-action <?php echo !$categorie_id ? 'active' : ''; ?>">
                Tous les produits
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?page=home&category=<?php echo $cat['id']; ?>"
                   class="list-group-item list-group-item-action <?php echo $categorie_id == $cat['id'] ? 'active' : ''; ?>">
                    <?php echo e($cat['nom']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-md-9">
        <h4 class="mb-3"><?php echo e($titre); ?></h4>

        <?php if (empty($produits)): ?>
            <p>Aucun produit dans cette catégorie.</p>
        <?php endif; ?>

        <div class="row row-cols-1 row-cols-md-3 g-3">
            <?php foreach ($produits as $p): ?>
                <?php
                    $catNom = '';
                    foreach ($categories as $c) {
                        if ($c['id'] == $p['categorie_id']) $catNom = $c['nom'];
                    }
                ?>
                <div class="col">
                    <div class="card h-100">
                        <div class="produit-img">
                            <span class="dot dot-top-left"></span>
                            <?php echo e($p['designation']); ?>
                            <span class="dot dot-bottom-right"></span>
                        </div>
                        <div class="card-body">
                            <span class="badge bg-secondary mb-2"><?php echo e($catNom); ?></span>
                            <h6 class="card-title"><?php echo e($p['designation']); ?></h6>
                            <p class="text-primary fw-bold"><?php echo prix($p['prix']); ?></p>
                            <a href="index.php?page=product&id=<?php echo $p['id']; ?>" class="btn btn-outline-primary w-100">
                                Voir les détails
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
