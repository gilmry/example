<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Mot de passe oublie<?= $this->endSection() ?>
<?= $this->section('subtitle') ?>Entrez votre email pour reinitialiser votre mot de passe<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Affichage des erreurs de validation -->
<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Lien de reinitialisation (mode dev) -->
<?php if (session()->getFlashdata('info')): ?>
    <div class="alert alert-info">
        <?= session()->getFlashdata('info') ?>
    </div>
<?php endif; ?>

<form action="<?= base_url('auth/forgotPassword') ?>" method="POST">
    <?= csrf_field() ?>

    <!-- Email -->
    <div class="mb-3">
        <label for="email" class="form-label fw-bold">Adresse email</label>
        <input type="email" class="form-control form-mk" id="email" name="email"
               value="<?= old('email') ?>" placeholder="exemple@email.com" required>
    </div>

    <!-- Bouton envoi -->
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-mk btn-lg">Envoyer le lien</button>
    </div>

    <!-- Retour connexion -->
    <p class="text-center text-muted">
        <a href="<?= base_url('auth/login') ?>" class="text-decoration-none" style="color: var(--mk-blue);">Retour a la connexion</a>
    </p>
</form>

<?= $this->endSection() ?>
