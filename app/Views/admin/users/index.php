<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Gestion des utilisateurs<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <h2 class="mb-4">Gestion des utilisateurs</h2>

    <div class="card card-mk p-4">
        <table id="usersTable" class="table table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Statut</th>
                    <th>Inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function () {
    var table = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: baseUrl + 'admin/users/ajax-list',
            type: 'POST',
            data: function (d) {
                d[csrfName] = csrfHash;
            }
        },
        columns: [
            { data: 'id' },
            { data: 'name' },
            { data: 'email' },
            {
                data: 'role',
                render: function (data) {
                    return data === 'admin'
                        ? '<span class="badge bg-danger">Admin</span>'
                        : '<span class="badge bg-primary">Parent</span>';
                }
            },
            {
                data: 'is_active',
                render: function (data, type, row) {
                    var checked = data == 1 ? 'checked' : '';
                    return '<div class="form-check form-switch">' +
                        '<input class="form-check-input toggle-active" type="checkbox" ' + checked +
                        ' data-id="' + row.id + '">' +
                        '</div>';
                }
            },
            { data: 'created_at' },
            {
                data: null,
                orderable: false,
                render: function (data) {
                    return '<a href="' + baseUrl + 'admin/users/view/' + data.id + '" class="btn btn-sm btn-mk btn-mk-blue">Voir</a> ' +
                        '<form action="' + baseUrl + 'admin/users/delete/' + data.id + '" method="POST" class="d-inline" ' +
                        'onsubmit="return confirm(\'Supprimer cet utilisateur ?\');">' +
                        '<input type="hidden" name="' + csrfName + '" value="' + csrfHash + '">' +
                        '<button type="submit" class="btn btn-sm btn-mk btn-mk-red">Supprimer</button></form>';
                }
            }
        ],
        language: {
            processing: "Traitement...",
            search: "Rechercher :",
            lengthMenu: "Afficher _MENU_ elements",
            info: "_START_ a _END_ sur _TOTAL_ elements",
            infoEmpty: "Aucun element",
            infoFiltered: "(filtre sur _MAX_ elements)",
            loadingRecords: "Chargement...",
            zeroRecords: "Aucun element correspondant",
            emptyTable: "Aucune donnee disponible",
            paginate: { first: "Premier", previous: "Precedent", next: "Suivant", last: "Dernier" }
        },
        order: [[0, 'desc']]
    });

    // Toggle active AJAX
    $('#usersTable').on('change', '.toggle-active', function () {
        var userId = $(this).data('id');
        var $toggle = $(this);
        $.ajax({
            url: baseUrl + 'admin/users/toggle-active/' + userId,
            type: 'POST',
            data: { [csrfName]: csrfHash },
            dataType: 'json',
            success: function (res) {
                if (!res.success) {
                    alert(res.message);
                    $toggle.prop('checked', !$toggle.prop('checked'));
                }
            },
            error: function () {
                alert('Erreur lors de la mise a jour.');
                $toggle.prop('checked', !$toggle.prop('checked'));
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
