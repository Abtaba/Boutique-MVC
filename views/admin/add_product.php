<div class="card mx-auto" style="max-width: 700px;">
    <div class="card-header bg-success text-white">Ajouter un nouveau produit</div>
    <div class="card-body">
        <form method="post" id="form-add-product" novalidate>
            <div class="mb-3">
                <label class="form-label">Designation</label>
                <input type="text" name="designation" id="prod-designation" class="form-control" required>
                <div class="invalid-feedback" id="prod-designation-error"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Catégorie</label>
                <select name="categorie_id" id="prod-categorie" class="form-select" required>
                    <option value="">-- Choisir une catégorie --</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo e($c['nom']); ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback" id="prod-categorie-error"></div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Prix</label>
                    <input type="number" step="0.01" name="prix" id="prod-prix" class="form-control" required>
                    <div class="invalid-feedback" id="prod-prix-error"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" id="prod-stock" class="form-control" required>
                    <div class="invalid-feedback" id="prod-stock-error"></div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Chemin de limage</label>
                <input type="text" name="image" id="prod-image" class="form-control" placeholder="assets/images/produits/produit.svg">
                <div class="form-text">Exemple : assets/images/produits/produit.svg</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" id="prod-description" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-success">Enregistrer</button>
            <a href="index.php?page=admin_products" class="btn btn-outline-secondary">Annuler</a>
        </form>
    </div>
</div>
