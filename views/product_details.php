<div class="card" style="max-width: 850px;">
    <div class="row g-0">
        <div class="col-md-5">
            <div class="produit-img h-100">
                <span class="dot dot-top-left"></span>
                <?php echo e($produit['designation']); ?>
                <span class="dot dot-bottom-right"></span>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card-body">
                <span class="badge bg-secondary mb-2"><?php echo e($produit['categorie_nom']); ?></span>
                <h4><?php echo e($produit['designation']); ?></h4>
                <p class="text-primary fw-bold fs-5"><?php echo prix($produit['prix']); ?></p>
                <p><strong>Quantité en stock :</strong> <?php echo $produit['stock']; ?></p>
                <p><?php echo e($produit['description']); ?></p>

                <a href="index.php?page=product&id=<?php echo $produit['id']; ?>&add=1" class="btn btn-success">
                    Ajouter au panier
                </a>
                <a href="index.php?page=home" class="btn btn-outline-secondary">Retour</a>
            </div>
        </div>
    </div>
</div>
