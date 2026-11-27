function afficherErreur(input, message, errorBoxId) {
    input.classList.add('is-invalid');
    var box = document.getElementById(errorBoxId);
    if (box) box.textContent = message;
}

function cacherErreur(input) {
    input.classList.remove('is-invalid');
}

document.addEventListener('DOMContentLoaded', function () {
    var formLogin = document.getElementById('form-login');
    if (formLogin) {
        formLogin.addEventListener('submit', function (e) {
            var ok = true;
            var email = document.getElementById('login-email');
            var password = document.getElementById('login-password');

            if (!email.value.includes('@')) {
                afficherErreur(email, "Merci d'entrer un email valide.", 'login-email-error');
                ok = false;
            } else {
                cacherErreur(email);
            }

            if (password.value.length < 4) {
                afficherErreur(password, "Le mot de passe est trop court.", 'login-password-error');
                ok = false;
            } else {
                cacherErreur(password);
            }

            if (!ok) e.preventDefault();
        });
    }

    var formRegister = document.getElementById('form-register');
    if (formRegister) {
        formRegister.addEventListener('submit', function (e) {
            var ok = true;

            var nom = document.getElementById('reg-nom');
            var prenom = document.getElementById('reg-prenom');
            var email = document.getElementById('reg-email');
            var tel = document.getElementById('reg-tel');
            var password = document.getElementById('reg-password');

            if (nom.value.trim() === '') {
                afficherErreur(nom, "Le nom est obligatoire.", 'reg-nom-error');
                ok = false;
            } else {
                cacherErreur(nom);
            }

            if (prenom.value.trim() === '') {
                afficherErreur(prenom, "Le prénom est obligatoire.", 'reg-prenom-error');
                ok = false;
            } else {
                cacherErreur(prenom);
            }

            if (!email.value.includes('@')) {
                afficherErreur(email, "Merci dentrer un email valide.", 'reg-email-error');
                ok = false;
            } else {
                cacherErreur(email);
            }

            if (tel.value.trim() !== '' && !/^0[0-9]{9}$/.test(tel.value.trim())) {
                afficherErreur(tel, "Numéro invalide, exemple : 0612345678", 'reg-tel-error');
                ok = false;
            } else {
                cacherErreur(tel);
            }

            if (password.value.length < 6) {
                afficherErreur(password, "6 caractères minimum.", 'reg-password-error');
                ok = false;
            } else {
                cacherErreur(password);
            }

            if (!ok) e.preventDefault();
        });
    }

    var formProduct = document.getElementById('form-add-product');
    if (formProduct) {
        formProduct.addEventListener('submit', function (e) {
            var ok = true;

            var designation = document.getElementById('prod-designation');
            var categorie = document.getElementById('prod-categorie');
            var prixInput = document.getElementById('prod-prix');
            var stockInput = document.getElementById('prod-stock');

            if (designation.value.trim() === '') {
                afficherErreur(designation, "La designation est obligatoire.", 'prod-designation-error');
                ok = false;
            } else {
                cacherErreur(designation);
            }

            if (categorie.value === '') {
                afficherErreur(categorie, "Choisissez une catégorie.", 'prod-categorie-error');
                ok = false;
            } else {
                cacherErreur(categorie);
            }

            if (prixInput.value === '' || parseFloat(prixInput.value) <= 0) {
                afficherErreur(prixInput, "Le prix doit être supérieur à 0.", 'prod-prix-error');
                ok = false;
            } else {
                cacherErreur(prixInput);
            }

            if (stockInput.value === '' || parseInt(stockInput.value) < 0) {
                afficherErreur(stockInput, "Le stock ne peut pas être négatif.", 'prod-stock-error');
                ok = false;
            } else {
                cacherErreur(stockInput);
            }

            if (!ok) e.preventDefault();
        });
    }

    var formCart = document.getElementById('form-cart');
    if (formCart) {
        formCart.addEventListener('submit', function (e) {
            var ok = true;
            var inputs = document.querySelectorAll('.qte-input');

            inputs.forEach(function (input) {
                var valeur = parseInt(input.value);
                var stock = parseInt(input.dataset.stock);

                if (isNaN(valeur) || valeur < 1) {
                    input.classList.add('is-invalid');
                    ok = false;
                } else if (valeur > stock) {
                    input.classList.add('is-invalid');
                    ok = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            if (!ok) e.preventDefault();
        });
    }

});
