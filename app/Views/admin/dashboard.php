<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Administration<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <h2 class="mb-4">Tableau de bord administrateur</h2>

    <!-- Stats globales -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <div style="font-size: 2rem; font-family: var(--mk-font-title); color: var(--mk-blue);">
                    <?= $totalUsers ?>
                </div>
                <small class="text-muted">Utilisateurs</small>
                <small class="d-block text-muted">(<?= $totalParents ?> parents, <?= $totalAdmins ?> admins)</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <div style="font-size: 2rem; font-family: var(--mk-font-title); color: var(--mk-green);">
                    <?= $totalChildren ?>
                </div>
                <small class="text-muted">Enfants inscrits</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <div style="font-size: 2rem; font-family: var(--mk-font-title); color: var(--mk-orange);">
                    <?= $completedSessions ?>
                </div>
                <small class="text-muted">Parties terminees</small>
                <small class="d-block text-muted">(<?= $totalSessions ?> total)</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <div style="font-size: 2rem; font-family: var(--mk-font-title); color: var(--mk-purple);">
                    <?= $globalRate ?>%
                </div>
                <small class="text-muted">Taux de reussite</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Derniers inscrits -->
        <div class="col-md-6">
            <div class="card card-mk p-4">
                <h4 class="mb-3">Derniers inscrits</h4>
                <?php if (empty($recentUsers)): ?>
                    <p class="text-muted">Aucun utilisateur.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>Nom</th><th>Email</th><th>Role</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentUsers as $u): ?>
                                    <tr>
                                        <td><?= esc($u['first_name'] . ' ' . $u['last_name']) ?></td>
                                        <td><?= esc($u['email']) ?></td>
                                        <td><span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>"><?= $u['role'] ?></span></td>
                                        <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="<?= base_url('admin/users') ?>" class="btn btn-mk btn-mk-blue btn-sm">Voir tous</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sessions recentes -->
        <div class="col-md-6">
            <div class="card card-mk p-4">
                <h4 class="mb-3">Parties recentes</h4>
                <?php if (empty($recentSessions)): ?>
                    <p class="text-muted">Aucune partie jouee.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>Enfant</th><th>Niveau</th><th>Score</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentSessions as $s): ?>
                                    <tr>
                                        <td><?= esc($s['child_name']) ?></td>
                                        <td><?= esc($s['level_name']) ?></td>
                                        <td><?= $s['correct_answers'] ?>/<?= $s['total_questions'] ?></td>
                                        <td><?= date('d/m H:i', strtotime($s['started_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="<?= base_url('admin/stats') ?>" class="btn btn-mk btn-mk-purple btn-sm">Statistiques</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Liens rapides -->
    <div class="row g-3 mt-3">
        <div class="col-md-3">
            <a href="<?= base_url('admin/users') ?>" class="card card-mk p-3 text-center text-decoration-none">
                <div style="font-size: 1.5rem;">👥</div>
                <small class="fw-bold">Utilisateurs</small>
            </a>
        </div>
        <div class="col-md-3">
            <a href="<?= base_url('admin/levels') ?>" class="card card-mk p-3 text-center text-decoration-none">
                <div style="font-size: 1.5rem;">📊</div>
                <small class="fw-bold">Niveaux</small>
            </a>
        </div>
        <div class="col-md-3">
            <a href="<?= base_url('admin/exercises') ?>" class="card card-mk p-3 text-center text-decoration-none">
                <div style="font-size: 1.5rem;">📝</div>
                <small class="fw-bold">Exercices</small>
            </a>
        </div>
        <div class="col-md-3">
            <a href="<?= base_url('admin/stats') ?>" class="card card-mk p-3 text-center text-decoration-none">
                <div style="font-size: 1.5rem;">📈</div>
                <small class="fw-bold">Statistiques</small>
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
