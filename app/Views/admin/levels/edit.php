<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Modifier <?= esc($level['name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <h2 class="mb-4">Modifier le niveau <?= $level['level_order'] ?></h2>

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
                <form action="<?= base_url('admin/levels/edit/' . $level['id']) ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Nom du niveau</label>
                        <input type="text" class="form-control form-mk" id="name" name="name"
                               value="<?= old('name', $level['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Description</label>
                        <textarea class="form-control form-mk" id="description" name="description"
                                  rows="3"><?= old('description', $level['description']) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="passing_score" class="form-label fw-bold">Score de passage</label>
                            <input type="number" class="form-control form-mk" id="passing_score" name="passing_score"
                                   value="<?= old('passing_score', $level['passing_score']) ?>" required min="1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="min_age" class="form-label fw-bold">Age minimum</label>
                            <input type="number" class="form-control form-mk" id="min_age" name="min_age"
                                   value="<?= old('min_age', $level['min_age']) ?>" required min="4" max="12">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="difficulty" class="form-label fw-bold">Difficulte (1-10)</label>
                            <input type="number" class="form-control form-mk" id="difficulty" name="difficulty"
                                   value="<?= old('difficulty', $level['difficulty']) ?>" required min="1" max="10">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="level_order" class="form-label fw-bold">Ordre</label>
                            <input type="number" class="form-control form-mk" id="level_order" name="level_order"
                                   value="<?= old('level_order', $level['level_order']) ?>" required min="1">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-mk btn-mk-orange">Enregistrer</button>
                        <a href="<?= base_url('admin/levels') ?>" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
