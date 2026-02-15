<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Inscription<?= $this->endSection() ?>
<?= $this->section('subtitle') ?>Creez votre compte parent<?= $this->endSection() ?>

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

<form action="<?= base_url('auth/register') ?>" method="POST" id="registerForm">
    <?= csrf_field() ?>

    <!-- Prenom -->
    <div class="mb-3">
        <label for="first_name" class="form-label fw-bold">Prenom</label>
        <input type="text" class="form-control form-mk" id="first_name" name="first_name"
               value="<?= old('first_name') ?>" placeholder="Votre prenom" required minlength="2">
    </div>

    <!-- Nom -->
    <div class="mb-3">
        <label for="last_name" class="form-label fw-bold">Nom</label>
        <input type="text" class="form-control form-mk" id="last_name" name="last_name"
               value="<?= old('last_name') ?>" placeholder="Votre nom" required minlength="2">
    </div>

    <!-- Email -->
    <div class="mb-3">
        <label for="email" class="form-label fw-bold">Adresse email</label>
        <input type="email" class="form-control form-mk" id="email" name="email"
               value="<?= old('email') ?>" placeholder="exemple@email.com" required>
        <div id="emailFeedback" class="form-text"></div>
    </div>

    <!-- Mot de passe -->
    <div class="mb-3">
        <label for="password" class="form-label fw-bold">Mot de passe</label>
        <input type="password" class="form-control form-mk" id="password" name="password"
               placeholder="Minimum 6 caracteres" required minlength="6">
    </div>

    <!-- Confirmation mot de passe -->
    <div class="mb-3">
        <label for="password_confirm" class="form-label fw-bold">Confirmer le mot de passe</label>
        <input type="password" class="form-control form-mk" id="password_confirm" name="password_confirm"
               placeholder="Retapez votre mot de passe" required>
    </div>

    <!-- Bouton inscription -->
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-mk btn-lg" id="btnRegister">S'inscrire</button>
    </div>

    <!-- Lien vers connexion -->
    <p class="text-center text-muted">
        Deja inscrit ? <a href="<?= base_url('auth/login') ?>" class="text-decoration-none" style="color: var(--mk-blue);">Se connecter</a>
    </p>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/auth.js') ?>"></script>
<?= $this->endSection() ?>
