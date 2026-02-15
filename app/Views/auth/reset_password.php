<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Reinitialiser le mot de passe<?= $this->endSection() ?>
<?= $this->section('subtitle') ?>Choisissez un nouveau mot de passe<?= $this->endSection() ?>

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

<form action="<?= base_url('auth/resetPassword') ?>" method="POST">
    <?= csrf_field() ?>

    <!-- Token cache -->
    <input type="hidden" name="token" value="<?= esc($token) ?>">

    <!-- Nouveau mot de passe -->
    <div class="mb-3">
        <label for="password" class="form-label fw-bold">Nouveau mot de passe</label>
        <input type="password" class="form-control form-mk" id="password" name="password"
               placeholder="Minimum 6 caracteres" required minlength="6">
    </div>

    <!-- Confirmation -->
    <div class="mb-3">
        <label for="password_confirm" class="form-label fw-bold">Confirmer le mot de passe</label>
        <input type="password" class="form-control form-mk" id="password_confirm" name="password_confirm"
               placeholder="Retapez votre mot de passe" required>
    </div>

    <!-- Bouton reinitialisation -->
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-mk btn-lg">Reinitialiser</button>
    </div>

    <!-- Retour connexion -->
    <p class="text-center text-muted">
        <a href="<?= base_url('auth/login') ?>" class="text-decoration-none" style="color: var(--mk-blue);">Retour a la connexion</a>
    </p>
</form>

<?= $this->endSection() ?>
