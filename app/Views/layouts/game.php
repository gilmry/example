<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MathKids - <?= $this->renderSection('title') ?></title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="<?= base_url('vendor/css/bootstrap.min.css') ?>" rel="stylesheet">
    <!-- jQuery UI CSS -->
    <link href="<?= base_url('vendor/css/jquery-ui.min.css') ?>" rel="stylesheet">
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
                    <span id="starCount"><?= session()->get('active_child_stars') ?? 0 ?></span> &#9733;
                </span>
                <a href="<?= base_url('game/index/' . session()->get('active_child_id')) ?>" class="btn btn-sm btn-light">Retour</a>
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
    <script src="<?= base_url('vendor/js/jquery.min.js') ?>"></script>
    <!-- jQuery UI -->
    <script src="<?= base_url('vendor/js/jquery-ui.min.js') ?>"></script>
    <!-- Bootstrap 5.3 JS -->
    <script src="<?= base_url('vendor/js/bootstrap.bundle.min.js') ?>"></script>

    <!-- Variables globales JS -->
    <script>
        var baseUrl  = '<?= rtrim(base_url(), '/') ?>/';
        var csrfName = '<?= csrf_token() ?>';
        var csrfHash = '<?= csrf_hash() ?>';
    </script>

    <!-- Game Engine + Sound Manager -->
    <script src="<?= base_url('js/game-engine.js') ?>"></script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
