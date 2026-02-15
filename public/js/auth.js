/**
 * auth.js
 *
 * Script pour les pages d'authentification.
 * Verification de l'unicite de l'email en AJAX (au blur du champ email)
 * sur le formulaire d'inscription.
 */
$(document).ready(function () {

    var $email         = $('#email');
    var $emailFeedback = $('#emailFeedback');
    var $btnRegister   = $('#btnRegister');
    var emailTimer     = null;

    // Verification email au blur et apres saisie (debounce 500ms)
    $email.on('blur keyup', function () {
        clearTimeout(emailTimer);

        var email = $.trim($email.val());

        // Reinitialiser le feedback si vide
        if (email === '') {
            $emailFeedback.text('').removeClass('text-danger text-success');
            $email.removeClass('is-invalid is-valid');
            $btnRegister.prop('disabled', false);
            return;
        }

        // Valider le format email cote client
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            $emailFeedback.text('Format email invalide.').addClass('text-danger').removeClass('text-success');
            $email.addClass('is-invalid').removeClass('is-valid');
            return;
        }

        // Debounce pour eviter trop de requetes
        emailTimer = setTimeout(function () {
            $.ajax({
                url: baseUrl + 'auth/checkEmail',
                type: 'POST',
                data: {
                    email: email,
                    [csrfName]: csrfHash
                },
                dataType: 'json',
                success: function (response) {
                    if (response.available) {
                        $emailFeedback.text(response.message)
                            .addClass('text-success').removeClass('text-danger');
                        $email.addClass('is-valid').removeClass('is-invalid');
                        $btnRegister.prop('disabled', false);
                    } else {
                        $emailFeedback.text(response.message)
                            .addClass('text-danger').removeClass('text-success');
                        $email.addClass('is-invalid').removeClass('is-valid');
                        $btnRegister.prop('disabled', true);
                    }
                },
                error: function () {
                    $emailFeedback.text('Erreur de verification.')
                        .addClass('text-danger').removeClass('text-success');
                }
            });
        }, 500);
    });
});
