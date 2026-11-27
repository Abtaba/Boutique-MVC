<h4 class="mb-3">Mon panier</h4>

<?php if (empty($lignes)): ?>
    <div class="alert alert-info">Votre panier est vide.</div>
    <a href="index.php?page=home" class="btn btn-primary">Voir les produits</a>
<?php else: ?>
    <form method="post" id="form-cart" novalidate>
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Stock</th>
                    <th>Quantité demandée</th>
                    <th>Sous-total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lignes as $ligne): ?>
                    <tr>
                        <td><?php echo e($ligne['produit']['designation']); ?></td>
                        <td><?php echo prix($ligne['produit']['prix']); ?></td>
                        <td><?php echo $ligne['produit']['stock']; ?></td>
                        <td style="max-width: 120px;">
                            <input type="number" min="1" max="<?php echo $ligne['produit']['stock']; ?>"
                                   name="qte[<?php echo $ligne['produit']['id']; ?>]"
                                   class="form-control qte-input"
                                   data-stock="<?php echo $ligne['produit']['stock']; ?>"
                                   value="<?php echo $ligne['qte']; ?>">
                            <div class="invalid-feedback">Quantite invalide.</div>
                        </td>
                        <td><?php echo prix($ligne['sousTotal']); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="4" class="text-end fw-bold">Total</td>
                    <td class="fw-bold"><?php echo prix($total); ?></td>
                </tr>
            </tbody>
        </table>

        <button type="submit" name="update" class="btn btn-outline-primary">Mettre a jour les quantites</button>
        <button type="submit" name="valider" class="btn btn-success">Valider la commande</button>
    </form>
<?php endif; ?>
