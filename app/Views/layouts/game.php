<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MathKids - <?= $this->renderSection('title') ?></title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- jQuery UI CSS -->
    <link href="https://cdn.jsdelivr.net/npm/jquery-ui@1.13.3/dist/themes/base/jquery-ui.min.css" rel="stylesheet">
    <!-- MathKids CSS -->
    <link href="<?= base_url('css/mathkids.css') ?>" rel="stylesheet">

    <?= $this->renderSection('styles') ?>
</head>
<body class="game-body" style="background: linear-gradient(180deg, #E8F5FE 0%, #F0F4FF 100%); min-height: 100vh;">

    <!-- Game Header -->
    <div class="game-header py-2 px-3" style="background: linear-gradient(135deg, var(--mk-blue), var(--mk-purple));">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <!-- Enfant info -->
            <div class="d-flex align-items-center">
                <?php if (session()->get('child_avatar')): ?>
                    <img src="<?= base_url('uploads/avatars/' . session()->get('child_avatar')) ?>"
                         class="avatar-circle avatar-circle-sm me-2" alt="Avatar">
                <?php endif; ?>
                <span class="text-white fw-bold"><?= esc(session()->get('child_name') ?? '') ?></span>
            </div>

            <!-- Niveau -->
            <div class="text-center">
                <span class="text-white fw-bold" style="font-family: var(--mk-font-title);">
                    <?= $this->renderSection('level_name') ?>
                </span>
            </div>

            <!-- Etoiles + Retour -->
            <div class="d-flex align-items-center">
                <span class="star-counter me-3">
                    <span id="star-count">0</span> &#9733;
                </span>
                <a href="<?= base_url('game') ?>" class="btn btn-sm btn-light">Retour</a>
            </div>
        </div>
    </div>

    <!-- Barre de progression -->
    <div class="container-fluid px-3 mt-2">
        <div class="progress progress-mk">
            <div class="progress-bar" role="progressbar" id="game-progress" style="width: 0%"></div>
        </div>
    </div>

    <!-- Zone de jeu -->
    <main class="container py-4">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <!-- jQuery UI -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-ui@1.13.3/dist/jquery-ui.min.js"></script>
    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Game Engine + Sound Manager -->
    <script src="<?= base_url('js/game-engine.js') ?>"></script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
