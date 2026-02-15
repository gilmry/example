<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Gestion des niveaux<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <h2 class="mb-4">Gestion des niveaux</h2>

    <div class="row g-4">
        <?php foreach ($levels as $level): ?>
            <div class="col-md-6 col-lg-4">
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

                    <div class="d-flex justify-content-between">
                        <small class="text-muted">Score requis : <?= $level['passing_score'] ?> | Age min : <?= $level['min_age'] ?> ans</small>
                        <a href="<?= base_url('admin/levels/edit/' . $level['id']) ?>"
                           class="btn btn-mk btn-mk-orange btn-sm">Modifier</a>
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
    $('.toggle-enabled').on('change', function () {
        var levelId = $(this).data('id');
        var $toggle = $(this);
        $.ajax({
            url: baseUrl + 'admin/levels/toggleEnabled/' + levelId,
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
                alert('Erreur.');
                $toggle.prop('checked', !$toggle.prop('checked'));
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
