<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Modifier <?= esc($child['name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <h2 class="mb-4">Modifier le profil de <?= esc($child['name']) ?></h2>

            <!-- Erreurs de validation -->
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
                <!-- Avatar actuel -->
                <div class="text-center mb-3">
                    <?php if ($child['avatar']): ?>
                        <img src="<?= base_url('uploads/avatars/' . $child['avatar']) ?>"
                             alt="<?= esc($child['name']) ?>" class="avatar-circle avatar-circle-lg">
                    <?php else: ?>
                        <div class="avatar-circle avatar-circle-lg mx-auto d-flex align-items-center justify-content-center"
                             style="background: var(--mk-blue); color: #fff; font-size: 2.5rem; font-family: var(--mk-font-title);">
                            <?= strtoupper(substr($child['name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <form action="<?= base_url('parent/children/edit/' . $child['id']) ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <!-- Prenom -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Prenom de l'enfant</label>
                        <input type="text" class="form-control form-mk" id="name" name="name"
                               value="<?= old('name', $child['name']) ?>" required minlength="2">
                    </div>

                    <!-- Age -->
                    <div class="mb-3">
                        <label for="age" class="form-label fw-bold">Age</label>
                        <select class="form-select form-mk" id="age" name="age" required>
                            <?php for ($i = 4; $i <= 12; $i++): ?>
                                <option value="<?= $i ?>" <?= old('age', $child['age']) == $i ? 'selected' : '' ?>><?= $i ?> ans</option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <!-- Nouvel avatar -->
                    <div class="mb-3">
                        <label for="avatar" class="form-label fw-bold">Changer l'avatar (optionnel)</label>
                        <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                        <small class="text-muted">Image JPG, PNG. Max 2 Mo.</small>
                    </div>

                    <!-- Boutons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-mk btn-mk-orange">Enregistrer</button>
                        <a href="<?= base_url('parent/children') ?>" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
