<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Modifier exercice #<?= $exercise['id'] ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <h2 class="mb-4">Modifier l'exercice #<?= $exercise['id'] ?></h2>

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
                <form action="<?= base_url('admin/exercises/edit/' . $exercise['id']) ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="level_id" class="form-label fw-bold">Niveau</label>
                            <select class="form-select form-mk" id="level_id" name="level_id" required>
                                <?php foreach ($levels as $l): ?>
                                    <option value="<?= $l['id'] ?>" <?= old('level_id', $exercise['level_id']) == $l['id'] ? 'selected' : '' ?>>
                                        <?= esc($l['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="question_type" class="form-label fw-bold">Type</label>
                            <select class="form-select form-mk" id="question_type" name="question_type" required>
                                <option value="multiple_choice" <?= old('question_type', $exercise['question_type']) === 'multiple_choice' ? 'selected' : '' ?>>QCM</option>
                                <option value="input" <?= old('question_type', $exercise['question_type']) === 'input' ? 'selected' : '' ?>>Saisie</option>
                                <option value="drag_drop" <?= old('question_type', $exercise['question_type']) === 'drag_drop' ? 'selected' : '' ?>>Drag & Drop</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="question_text" class="form-label fw-bold">Question</label>
                        <textarea class="form-control form-mk" id="question_text" name="question_text"
                                  rows="2" required><?= old('question_text', $exercise['question_text']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="correct_answer" class="form-label fw-bold">Reponse correcte</label>
                        <input type="text" class="form-control form-mk" id="correct_answer" name="correct_answer"
                               value="<?= old('correct_answer', $exercise['correct_answer']) ?>" required>
                    </div>

                    <div id="optionsGroup">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="option_a" class="form-label">Option A</label>
                                <input type="text" class="form-control" id="option_a" name="option_a"
                                       value="<?= old('option_a', $exercise['option_a']) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="option_b" class="form-label">Option B</label>
                                <input type="text" class="form-control" id="option_b" name="option_b"
                                       value="<?= old('option_b', $exercise['option_b']) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="option_c" class="form-label">Option C</label>
                                <input type="text" class="form-control" id="option_c" name="option_c"
                                       value="<?= old('option_c', $exercise['option_c']) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="option_d" class="form-label">Option D</label>
                                <input type="text" class="form-control" id="option_d" name="option_d"
                                       value="<?= old('option_d', $exercise['option_d']) ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Drag & Drop : paires element/zone -->
                    <div id="dragGroup" style="display:none;">
                        <input type="hidden" id="drag_data" name="drag_data" value="<?= esc(old('drag_data', $exercise['drag_data'])) ?>">
                        <label class="form-label fw-bold">Paires (element a deplacer → zone cible)</label>
                        <small class="text-muted d-block mb-2">Ajoutez les elements que l'enfant devra glisser vers la bonne zone.</small>
                        <div id="dragPairs">
                            <div class="drag-pair row mb-2">
                                <div class="col-5">
                                    <input type="text" class="form-control drag-item-input" placeholder="Element (ex: Triangle)">
                                </div>
                                <div class="col-1 text-center pt-2">→</div>
                                <div class="col-5">
                                    <input type="text" class="form-control drag-target-input" placeholder="Zone (ex: 3 cotes)">
                                </div>
                                <div class="col-1">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-pair" title="Supprimer">&times;</button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addPair">+ Ajouter une paire</button>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="points" class="form-label fw-bold">Points</label>
                            <input type="number" class="form-control form-mk" id="points" name="points"
                                   value="<?= old('points', $exercise['points']) ?>" required min="1">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="time_limit" class="form-label fw-bold">Temps limite (sec)</label>
                            <input type="number" class="form-control form-mk" id="time_limit" name="time_limit"
                                   value="<?= old('time_limit', $exercise['time_limit']) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="image" class="form-label fw-bold">Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <?php if ($exercise['image']): ?>
                                <small class="text-muted">Actuelle : <?= esc($exercise['image']) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-mk btn-mk-orange">Enregistrer</button>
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
            $('#correct_answer').val('all_matched').closest('.mb-3').hide();
        } else {
            $('#optionsGroup').show();
            $('#dragGroup').hide();
            $('#correct_answer').closest('.mb-3').show();
            if ($('#correct_answer').val() === 'all_matched') {
                $('#correct_answer').val('');
            }
        }
    }).trigger('change');

    // Ajouter une paire drag & drop
    $('#addPair').on('click', function () {
        var $pair = $('#dragPairs .drag-pair:first').clone();
        $pair.find('input').val('');
        $('#dragPairs').append($pair);
    });

    // Supprimer une paire
    $(document).on('click', '.remove-pair', function () {
        if ($('#dragPairs .drag-pair').length > 1) {
            $(this).closest('.drag-pair').remove();
        }
    });

    // Construire le JSON avant soumission
    $('form').on('submit', function () {
        if ($('#question_type').val() === 'drag_drop') {
            var items = [];
            var targets = [];
            $('#dragPairs .drag-pair').each(function () {
                var itemLabel = $.trim($(this).find('.drag-item-input').val());
                var targetLabel = $.trim($(this).find('.drag-target-input').val());
                if (itemLabel && targetLabel) {
                    var id = itemLabel.toLowerCase().replace(/[^a-z0-9]/g, '_');
                    items.push({ id: id, label: itemLabel });
                    targets.push({ id: id, label: targetLabel });
                }
            });
            $('#drag_data').val(JSON.stringify({ items: items, targets: targets }));
            $('#correct_answer').val('all_matched');
        }
    });

    // Remplir les paires depuis le JSON existant
    var existingData = $('#drag_data').val();
    if (existingData) {
        try {
            var parsed = JSON.parse(existingData);
            if (parsed.items && parsed.targets) {
                $('#dragPairs').empty();
                for (var i = 0; i < parsed.items.length; i++) {
                    var $pair = $('<div class="drag-pair row mb-2">' +
                        '<div class="col-5"><input type="text" class="form-control drag-item-input" placeholder="Element"></div>' +
                        '<div class="col-1 text-center pt-2">→</div>' +
                        '<div class="col-5"><input type="text" class="form-control drag-target-input" placeholder="Zone"></div>' +
                        '<div class="col-1"><button type="button" class="btn btn-sm btn-outline-danger remove-pair">&times;</button></div>' +
                        '</div>');
                    $pair.find('.drag-item-input').val(parsed.items[i].label);
                    $pair.find('.drag-target-input').val(parsed.targets[i].label);
                    $('#dragPairs').append($pair);
                }
            }
        } catch (e) {}
    }
});
</script>
<?= $this->endSection() ?>
