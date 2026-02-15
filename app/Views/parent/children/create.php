<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Ajouter un enfant<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <h2 class="mb-4">Ajouter un enfant</h2>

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
                <form action="<?= base_url('parent/children/create') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <!-- Prenom -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Prenom de l'enfant</label>
                        <input type="text" class="form-control form-mk" id="name" name="name"
                               value="<?= old('name') ?>" placeholder="Prenom" required minlength="2">
                    </div>

                    <!-- Age -->
                    <div class="mb-3">
                        <label for="age" class="form-label fw-bold">Age</label>
                        <select class="form-select form-mk" id="age" name="age" required>
                            <option value="">Choisir l'age</option>
                            <?php for ($i = 4; $i <= 12; $i++): ?>
                                <option value="<?= $i ?>" <?= old('age') == $i ? 'selected' : '' ?>><?= $i ?> ans</option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <!-- Avatar -->
                    <div class="mb-3">
                        <label for="avatar" class="form-label fw-bold">Avatar (optionnel)</label>
                        <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                        <small class="text-muted">Image JPG, PNG. Max 2 Mo.</small>
                    </div>

                    <!-- Boutons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-mk btn-mk-green">Creer le profil</button>
                        <a href="<?= base_url('parent/children') ?>" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
