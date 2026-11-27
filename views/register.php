<div class="card mx-auto" style="max-width: 650px;">
    <div class="card-header bg-primary text-white">Inscription client</div>
    <div class="card-body">

        <?php if (!empty($erreur)): ?>
            <div class="alert alert-danger"><?php echo $erreur; ?></div>
        <?php endif; ?>

        <form method="post" id="form-register" novalidate>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" id="reg-nom" class="form-control" required>
                    <div class="invalid-feedback" id="reg-nom-error"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" id="reg-prenom" class="form-control" required>
                    <div class="invalid-feedback" id="reg-prenom-error"></div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="reg-email" class="form-control" required>
                    <div class="invalid-feedback" id="reg-email-error"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="tel" id="reg-tel" class="form-control" placeholder="06XXXXXXXX">
                    <div class="invalid-feedback" id="reg-tel-error"></div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" id="reg-password" class="form-control" required>
                <div class="invalid-feedback" id="reg-password-error"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Adresse de livraison</label>
                <textarea name="adresse" id="reg-adresse" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100">Minscrire</button>
        </form>
    </div>
</div>
