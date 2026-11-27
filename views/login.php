<div class="card mx-auto" style="max-width: 450px;">
    <div class="card-header bg-primary text-white">Authentification</div>
    <div class="card-body">

        <?php if (!empty($erreur)): ?>
            <div class="alert alert-danger"><?php echo $erreur; ?></div>
        <?php endif; ?>

        <form method="post" id="form-login" novalidate>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="login-email" class="form-control" required>
                <div class="invalid-feedback" id="login-email-error"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" id="login-password" class="form-control" required>
                <div class="invalid-feedback" id="login-password-error"></div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Sauthentifier</button>
        </form>

        <p class="text-center mt-3 mb-0">
            Vous navez pas de compte ? <a href="index.php?page=register">Creer un compte</a>
        </p>
    </div>
</div>
