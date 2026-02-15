<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Gestion des niveaux<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Gestion des niveaux</h2>
        <a href="<?= base_url('admin/levels/create') ?>" class="btn btn-mk btn-mk-green">
            + Creer un niveau
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($levels as $level): ?>
            <div class="col-md-6 col-lg-4" id="level-card-<?= $level['id'] ?>">
                <div class="card card-mk p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="mb-0">
                            <span class="badge bg-secondary me-1"><?= $level['level_order'] ?></span>
                            <?= esc($level['name']) ?>
                        </h5>
                        <div class="form-check form-switch">
                            <input class="form-check-input toggle-enabled" type="checkbox"
                                   data-id="<?= $level['id'] ?>"
                                   <?= $level['is_enabled'] ? 'checked' : '' ?>>
                        </div>
                    </div>

                    <p class="text-muted small mb-2"><?= esc($level['description'] ?? '') ?></p>

                    <div class="row text-center mb-3">
                        <div class="col-4">
                            <strong><?= $level['difficulty'] ?></strong>
                            <small class="d-block text-muted">Difficulte</small>
                        </div>
                        <div class="col-4">
                            <strong><?= $level['exercise_count'] ?></strong>
                            <small class="d-block text-muted">Exercices</small>
                        </div>
                        <div class="col-4">
                            <strong><?= $level['session_count'] ?></strong>
                            <small class="d-block text-muted">Sessions</small>
                        </div>
                    </div>

                    <div class="mb-2">
                        <small class="text-muted">Score requis : <?= $level['passing_score'] ?> | Age min : <?= $level['min_age'] ?> ans</small>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?= base_url('admin/exercises/create?level_id=' . $level['id']) ?>"
                           class="btn btn-mk btn-mk-blue btn-sm">+ Exercice</a>
                        <a href="<?= base_url('admin/levels/edit/' . $level['id']) ?>"
                           class="btn btn-mk btn-mk-orange btn-sm">Modifier</a>
                        <button class="btn btn-outline-danger btn-sm btn-delete-level"
                                data-id="<?= $level['id'] ?>"
                                data-name="<?= esc($level['name']) ?>">Supprimer</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function () {
    // Toggle activation (AJAX)
    $('.toggle-enabled').on('change', function () {
        var levelId = $(this).data('id');
        var $toggle = $(this);
        $.ajax({
            url: baseUrl + 'admin/levels/toggle-enabled/' + levelId,
            type: 'POST',
            data: { [csrfName]: csrfHash },
            dataType: 'json',
            success: function (res) {
                if (!res.success) {
                    showToast(res.message, 'error');
                    $toggle.prop('checked', !$toggle.prop('checked'));
                }
            },
            error: function () {
                showToast('Erreur.', 'error');
                $toggle.prop('checked', !$toggle.prop('checked'));
            }
        });
    });

    // Suppression (AJAX)
    $('.btn-delete-level').on('click', function () {
        var levelId = $(this).data('id');
        var levelName = $(this).data('name');
        if (!confirm('Supprimer le niveau "' + levelName + '" ?\nCette action est irreversible.')) {
            return;
        }
        $.ajax({
            url: baseUrl + 'admin/levels/delete/' + levelId,
            type: 'POST',
            data: { [csrfName]: csrfHash },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    showToast(res.message, 'success');
                    $('#level-card-' + levelId).fadeOut(400, function () {
                        $(this).remove();
                    });
                } else {
                    showToast(res.message, 'error');
                }
            },
            error: function () {
                showToast('Erreur lors de la suppression.', 'error');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
