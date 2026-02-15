<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Connexion<?= $this->endSection() ?>
<?= $this->section('subtitle') ?>Connectez-vous a votre compte<?= $this->endSection() ?>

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

<form action="<?= base_url('auth/login') ?>" method="POST">
    <?= csrf_field() ?>

    <!-- Email -->
    <div class="mb-3">
        <label for="email" class="form-label fw-bold">Adresse email</label>
        <input type="email" class="form-control form-mk" id="email" name="email"
               value="<?= old('email') ?>" placeholder="exemple@email.com" required>
    </div>

    <!-- Mot de passe -->
    <div class="mb-3">
        <label for="password" class="form-label fw-bold">Mot de passe</label>
        <input type="password" class="form-control form-mk" id="password" name="password"
               placeholder="Votre mot de passe" required>
    </div>

    <!-- Bouton connexion -->
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-mk btn-lg">Se connecter</button>
    </div>

    <!-- Liens -->
    <div class="text-center">
        <p class="text-muted mb-1">
            <a href="<?= base_url('auth/forgotPassword') ?>" class="text-decoration-none" style="color: var(--mk-orange);">Mot de passe oublie ?</a>
        </p>
        <p class="text-muted">
            Pas encore inscrit ? <a href="<?= base_url('auth/register') ?>" class="text-decoration-none" style="color: var(--mk-blue);">Creer un compte</a>
        </p>
    </div>
</form>

<?= $this->endSection() ?>
