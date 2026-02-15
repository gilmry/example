<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Tableau de bord<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <h2 class="mb-4">Bonjour, <?= esc(session()->get('user_name')) ?> !</h2>

    <?php if (empty($children)): ?>
        <div class="text-center py-5">
            <h4 class="text-muted">Bienvenue sur MathKids !</h4>
            <p class="text-muted">Commencez par creer un profil pour votre enfant.</p>
            <a href="<?= base_url('parent/children/create') ?>" class="btn btn-mk btn-mk-green btn-lg">
                + Ajouter un enfant
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($children as $child): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-mk p-4">
                        <div class="d-flex align-items-center mb-3">
                            <!-- Avatar -->
                            <?php if ($child['avatar']): ?>
                                <img src="<?= base_url('uploads/avatars/' . $child['avatar']) ?>"
                                     alt="<?= esc($child['name']) ?>" class="avatar-circle me-3">
                            <?php else: ?>
                                <div class="avatar-circle me-3 d-flex align-items-center justify-content-center"
                                     style="background: var(--mk-blue); color: #fff; font-size: 1.5rem; font-family: var(--mk-font-title);">
                                    <?= strtoupper(substr($child['name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h5 class="mb-0"><?= esc($child['name']) ?></h5>
                                <small class="text-muted"><?= esc($child['age']) ?> ans</small>
                            </div>
                        </div>

                        <!-- Stats rapides -->
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <div style="font-size: 1.5rem; font-family: var(--mk-font-title); color: var(--mk-yellow);">
                                    <?= $child['total_stars'] ?>
                                </div>
                                <small class="text-muted">Etoiles</small>
                            </div>
                            <div class="col-4">
                                <div style="font-size: 1.5rem; font-family: var(--mk-font-title); color: var(--mk-green);">
                                    <?= $child['levels_completed'] ?>
                                </div>
                                <small class="text-muted">Niveaux</small>
                            </div>
                            <div class="col-4">
                                <div style="font-size: 1.5rem; font-family: var(--mk-font-title); color: var(--mk-blue);">
                                    <?= $child['stats']['total_sessions'] ?? 0 ?>
                                </div>
                                <small class="text-muted">Parties</small>
                            </div>
                        </div>

                        <!-- Taux de reussite -->
                        <?php
                            $totalAnswered = $child['stats']['total_answered'] ?? 0;
                            $totalCorrect  = $child['stats']['total_correct'] ?? 0;
                            $successRate   = $totalAnswered > 0 ? round(($totalCorrect / $totalAnswered) * 100) : 0;
                        ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="fw-bold">Taux de reussite</small>
                                <small><?= $successRate ?>%</small>
                            </div>
                            <div class="progress progress-mk">
                                <div class="progress-bar" style="width: <?= $successRate ?>%;"></div>
                            </div>
                        </div>

                        <!-- Bouton Jouer -->
                        <div class="mb-3">
                            <a href="<?= base_url('game/index/' . $child['id']) ?>"
                               class="btn btn-mk btn-mk-green btn-lg w-100">
                                Jouer !
                            </a>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex gap-2">
                            <a href="<?= base_url('parent/children/profile/' . $child['id']) ?>"
                               class="btn btn-mk btn-mk-blue btn-sm flex-fill">Voir le profil</a>
                            <a href="<?= base_url('parent/progression/' . $child['id']) ?>"
                               class="btn btn-mk btn-mk-purple btn-sm flex-fill">Progression</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Lien ajout -->
        <div class="text-center mt-4">
            <a href="<?= base_url('parent/children/create') ?>" class="btn btn-mk btn-mk-green">
                + Ajouter un enfant
            </a>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
