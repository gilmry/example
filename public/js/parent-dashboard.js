/**
 * parent-dashboard.js
 *
 * Scripts pour le module parent : graphiques de progression,
 * animations des stats et interactions du tableau de bord.
 */
$(document).ready(function () {

    // ===================== ANIMATION COMPTEURS =====================
    // Anime les compteurs de stats au chargement
    $('.stat-counter').each(function () {
        var $this = $(this);
        var target = parseInt($this.data('target'), 10) || 0;

        $({ count: 0 }).animate({ count: target }, {
            duration: 1000,
            easing: 'swing',
            step: function () {
                $this.text(Math.floor(this.count));
            },
            complete: function () {
                $this.text(target);
            }
        });
    });

    // ===================== CONFIRMATION SUPPRESSION =====================
    // Confirmation avant suppression d'un profil enfant
    $('.btn-delete-child').on('click', function (e) {
        var childName = $(this).data('name');
        if (!confirm('Etes-vous sur de vouloir supprimer le profil de ' + childName + ' ? Cette action est irreversible.')) {
            e.preventDefault();
        }
    });

    // ===================== PREVIEW AVATAR =====================
    // Previsualisation de l'avatar lors de l'upload
    $('#avatar').on('change', function () {
        var file = this.files[0];
        if (file) {
            // Verifier le type
            if (!file.type.match('image.*')) {
                alert('Veuillez selectionner une image valide.');
                $(this).val('');
                return;
            }

            // Verifier la taille (max 2 Mo)
            if (file.size > 2 * 1024 * 1024) {
                alert('L\'image ne doit pas depasser 2 Mo.');
                $(this).val('');
                return;
            }

            // Previsualisation
            var reader = new FileReader();
            reader.onload = function (e) {
                var $preview = $('#avatarPreview');
                if ($preview.length) {
                    $preview.attr('src', e.target.result).show();
                }
            };
            reader.readAsDataURL(file);
        }
    });
});
