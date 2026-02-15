/**
 * admin-datatables.js
 *
 * Scripts communs pour les pages admin :
 * initialisation DataTables, toggles AJAX,
 * confirmations de suppression.
 */
$(document).ready(function () {

    // ===================== DATATABLES DEFAULTS =====================
    // Configuration par defaut pour toutes les DataTables admin
    if ($.fn.DataTable) {
        $.extend(true, $.fn.dataTable.defaults, {
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json'
            },
            pageLength: 25,
            responsive: true
        });
    }

    // ===================== TOGGLE GENERIQUE =====================
    // Handler generique pour les toggles AJAX (switch on/off)
    $(document).on('change', '.ajax-toggle', function () {
        var $toggle = $(this);
        var url     = $toggle.data('url');

        if (!url) return;

        $.ajax({
            url: url,
            type: 'POST',
            data: { [csrfName]: csrfHash },
            dataType: 'json',
            success: function (res) {
                if (!res.success) {
                    alert(res.message || 'Erreur.');
                    $toggle.prop('checked', !$toggle.prop('checked'));
                }
            },
            error: function () {
                alert('Erreur de communication avec le serveur.');
                $toggle.prop('checked', !$toggle.prop('checked'));
            }
        });
    });

    // ===================== SUPPRESSION GENERIQUE =====================
    // Handler generique pour les boutons de suppression AJAX
    $(document).on('click', '.ajax-delete', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var url  = $btn.data('url');
        var name = $btn.data('name') || 'cet element';

        if (!confirm('Supprimer ' + name + ' ?')) return;

        $.ajax({
            url: url,
            type: 'POST',
            data: { [csrfName]: csrfHash },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    // Recharger le DataTable le plus proche
                    var $table = $btn.closest('table');
                    if ($table.length && $.fn.DataTable.isDataTable($table)) {
                        $table.DataTable().ajax.reload();
                    } else {
                        location.reload();
                    }
                } else {
                    alert(res.message || 'Erreur lors de la suppression.');
                }
            },
            error: function () {
                alert('Erreur de communication.');
            }
        });
    });

    // ===================== CONFIRMATION POST =====================
    // Confirmation avant soumission de formulaires de suppression
    $('form.confirm-delete').on('submit', function (e) {
        if (!confirm('Etes-vous sur ? Cette action est irreversible.')) {
            e.preventDefault();
        }
    });
});
