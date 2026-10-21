<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Administration des produits</h4>
    <a href="index.php?page=admin_add_product" class="btn btn-success">Ajouter un produit</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Désignation</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Image</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($produits as $p): ?>
            <tr>
                <td><?php echo $p['id']; ?></td>
                <td><?php echo e($p['designation']); ?></td>
                <td><?php echo e($p['categorie_nom']); ?></td>
                <td><?php echo prix($p['prix']); ?></td>
                <td><?php echo $p['stock']; ?></td>
                <td><?php echo e($p['image']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
