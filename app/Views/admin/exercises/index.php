<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Gestion des exercices<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des exercices</h2>
        <a href="<?= base_url('admin/exercises/create') ?>" class="btn btn-mk btn-mk-green">+ Ajouter</a>
    </div>

    <!-- Filtre par niveau -->
    <div class="card card-mk p-3 mb-3">
        <div class="row align-items-center">
            <div class="col-auto">
                <label class="fw-bold">Filtrer par niveau :</label>
            </div>
            <div class="col-md-4">
                <select id="levelFilter" class="form-select">
                    <option value="">Tous les niveaux</option>
                    <?php foreach ($levels as $l): ?>
                        <option value="<?= $l['id'] ?>"><?= esc($l['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <div class="card card-mk p-4">
        <table id="exercisesTable" class="table table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Niveau</th>
                    <th>Question</th>
                    <th>Type</th>
                    <th>Reponse</th>
                    <th>Points</th>
                    <th>Actif</th>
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
    var table = $('#exercisesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: baseUrl + 'admin/exercises/ajax-list',
            type: 'POST',
            data: function (d) {
                d.level_id = $('#levelFilter').val();
                d[csrfName] = csrfHash;
            }
        },
        columns: [
            { data: 'id' },
            { data: 'level_name' },
            { data: 'question_text' },
            {
                data: 'question_type',
                render: function (data) {
                    var labels = { 'multiple_choice': 'QCM', 'input': 'Saisie', 'drag_drop': 'Drag & Drop' };
                    return '<span class="badge bg-info">' + (labels[data] || data) + '</span>';
                }
            },
            { data: 'correct_answer' },
            { data: 'points' },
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
            {
                data: null,
                orderable: false,
                render: function (data) {
                    return '<a href="' + baseUrl + 'admin/exercises/edit/' + data.id + '" class="btn btn-sm btn-mk btn-mk-orange">Modifier</a> ' +
                        '<button class="btn btn-sm btn-mk btn-mk-red btn-delete" data-id="' + data.id + '">Supprimer</button>';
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
        order: [[0, 'asc']]
    });

    // Filtre par niveau
    $('#levelFilter').on('change', function () {
        table.ajax.reload();
    });

    // Toggle active AJAX
    $('#exercisesTable').on('change', '.toggle-active', function () {
        var id = $(this).data('id');
        var $toggle = $(this);
        $.ajax({
            url: baseUrl + 'admin/exercises/toggle-active/' + id,
            type: 'POST',
            data: { [csrfName]: csrfHash },
            dataType: 'json',
            success: function (res) {
                if (!res.success) {
                    alert(res.message);
                    $toggle.prop('checked', !$toggle.prop('checked'));
                }
            }
        });
    });

    // Suppression AJAX
    $('#exercisesTable').on('click', '.btn-delete', function () {
        var id = $(this).data('id');
        if (confirm('Supprimer cet exercice ?')) {
            $.ajax({
                url: baseUrl + 'admin/exercises/delete/' + id,
                type: 'POST',
                data: { [csrfName]: csrfHash },
                dataType: 'json',
                success: function (res) {
                    if (res.success) {
                        table.ajax.reload();
                    } else {
                        alert(res.message);
                    }
                }
            });
        }
    });
});
</script>
<?= $this->endSection() ?>
