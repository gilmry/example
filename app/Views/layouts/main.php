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
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- MathKids CSS -->
    <link href="<?= base_url('css/mathkids.css') ?>" rel="stylesheet">

    <?= $this->renderSection('styles') ?>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-mk">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">MathKids</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (session()->get('user_id')): ?>
                        <?php if (session()->get('role') === 'parent'): ?>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('parent/dashboard') ?>">Tableau de bord</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('parent/children') ?>">Mes enfants</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('game') ?>">Jouer</a></li>
                        <?php elseif (session()->get('role') === 'admin'): ?>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/users') ?>">Utilisateurs</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/levels') ?>">Niveaux</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/stats') ?>">Statistiques</a></li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('auth/logout') ?>">
                                Deconnexion (<?= esc(session()->get('first_name')) ?>)
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('auth/login') ?>">Connexion</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('auth/register') ?>">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash messages -->
    <div class="container mt-3">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Contenu principal -->
    <main class="container py-4">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="text-center py-3 mt-4" style="background: #f8f9fa;">
        <p class="mb-0" style="font-family: var(--mk-font-body); color: #999;">MathKids &copy; <?= date('Y') ?></p>
    </footer>

    <!-- jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <!-- jQuery UI -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-ui@1.13.3/dist/jquery-ui.min.js"></script>
    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    <!-- Variables globales JS -->
    <script>
        var baseUrl  = '<?= rtrim(base_url(), '/') ?>/';
        var csrfName = '<?= csrf_token() ?>';
        var csrfHash = '<?= csrf_hash() ?>';

        // Toast notification (#178)
        function showToast(message, type) {
            type = type || 'success';
            var $toast = $('<div class="toast-mk toast-' + type + '">' + message + '</div>');
            $('body').append($toast);
            setTimeout(function() { $toast.addClass('show'); }, 50);
            setTimeout(function() {
                $toast.removeClass('show');
                setTimeout(function() { $toast.remove(); }, 400);
            }, 3000);
        }

        // Spinner AJAX (#177)
        function showSpinner() {
            $('body').append('<div class="ajax-spinner-overlay" id="ajaxSpinner"><div class="ajax-spinner"></div></div>');
        }
        function hideSpinner() {
            $('#ajaxSpinner').remove();
        }
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
