<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Ajouter un exercice<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <h2 class="mb-4">Ajouter un exercice</h2>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card card-mk p-4">
                <form action="<?= base_url('admin/exercises/create') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row">
                        <!-- Niveau -->
                        <div class="col-md-6 mb-3">
                            <label for="level_id" class="form-label fw-bold">Niveau</label>
                            <select class="form-select form-mk" id="level_id" name="level_id" required>
                                <option value="">Choisir le niveau</option>
                                <?php foreach ($levels as $l): ?>
                                    <option value="<?= $l['id'] ?>" <?= (old('level_id') ?: ($_GET['level_id'] ?? '')) == $l['id'] ? 'selected' : '' ?>>
                                        <?= esc($l['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Type -->
                        <div class="col-md-6 mb-3">
                            <label for="question_type" class="form-label fw-bold">Type de question</label>
                            <select class="form-select form-mk" id="question_type" name="question_type" required>
                                <option value="multiple_choice" <?= old('question_type') === 'multiple_choice' ? 'selected' : '' ?>>QCM (multiple_choice)</option>
                                <option value="input" <?= old('question_type') === 'input' ? 'selected' : '' ?>>Saisie (input)</option>
                                <option value="drag_drop" <?= old('question_type') === 'drag_drop' ? 'selected' : '' ?>>Drag & Drop</option>
                            </select>
                        </div>
                    </div>

                    <!-- Question -->
                    <div class="mb-3">
                        <label for="question_text" class="form-label fw-bold">Question</label>
                        <textarea class="form-control form-mk" id="question_text" name="question_text"
                                  rows="2" required><?= old('question_text') ?></textarea>
                    </div>

                    <!-- Reponse correcte -->
                    <div class="mb-3">
                        <label for="correct_answer" class="form-label fw-bold">Reponse correcte</label>
                        <input type="text" class="form-control form-mk" id="correct_answer" name="correct_answer"
                               value="<?= old('correct_answer') ?>" required>
                    </div>

                    <!-- Options QCM -->
                    <div id="optionsGroup">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="option_a" class="form-label">Option A</label>
                                <input type="text" class="form-control" id="option_a" name="option_a" value="<?= old('option_a') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="option_b" class="form-label">Option B</label>
                                <input type="text" class="form-control" id="option_b" name="option_b" value="<?= old('option_b') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="option_c" class="form-label">Option C</label>
                                <input type="text" class="form-control" id="option_c" name="option_c" value="<?= old('option_c') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="option_d" class="form-label">Option D</label>
                                <input type="text" class="form-control" id="option_d" name="option_d" value="<?= old('option_d') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Drag data (JSON) -->
                    <div id="dragGroup" style="display:none;">
                        <div class="mb-3">
                            <label for="drag_data" class="form-label fw-bold">Drag Data (JSON)</label>
                            <textarea class="form-control" id="drag_data" name="drag_data" rows="5"
                                      placeholder='{"items":[...],"zones":[...]}'><?= old('drag_data') ?></textarea>
                            <small class="text-muted">Format JSON avec items et zones.</small>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Points -->
                        <div class="col-md-4 mb-3">
                            <label for="points" class="form-label fw-bold">Points</label>
                            <input type="number" class="form-control form-mk" id="points" name="points"
                                   value="<?= old('points', 1) ?>" required min="1">
                        </div>

                        <!-- Time limit -->
                        <div class="col-md-4 mb-3">
                            <label for="time_limit" class="form-label fw-bold">Temps limite (sec)</label>
                            <input type="number" class="form-control form-mk" id="time_limit" name="time_limit"
                                   value="<?= old('time_limit') ?>" placeholder="Optionnel">
                        </div>

                        <!-- Image -->
                        <div class="col-md-4 mb-3">
                            <label for="image" class="form-label fw-bold">Image (optionnel)</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-mk btn-mk-green">Creer</button>
                        <a href="<?= base_url('admin/exercises') ?>" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function () {
    // Afficher/masquer les champs selon le type
    $('#question_type').on('change', function () {
        var type = $(this).val();
        if (type === 'drag_drop') {
            $('#optionsGroup').hide();
            $('#dragGroup').show();
        } else {
            $('#optionsGroup').show();
            $('#dragGroup').hide();
        }
    }).trigger('change');
});
</script>
<?= $this->endSection() ?>
