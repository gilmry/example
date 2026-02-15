<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Choisir un niveau<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- En-tete enfant -->
    <div class="d-flex align-items-center mb-4">
        <?php if ($child['avatar']): ?>
            <img src="<?= base_url('uploads/avatars/' . $child['avatar']) ?>"
                 class="avatar-circle me-3" alt="<?= esc($child['name']) ?>">
        <?php else: ?>
            <div class="avatar-circle me-3 d-flex align-items-center justify-content-center"
                 style="background: var(--mk-blue); color: #fff; font-size: 1.5rem; font-family: var(--mk-font-title);">
                <?= strtoupper(substr($child['name'], 0, 1)) ?>
            </div>
        <?php endif; ?>
        <div>
            <h2 class="mb-0">Salut <?= esc($child['name']) ?> !</h2>
            <p class="star-counter mb-0">⭐ <?= $child['total_stars'] ?> etoiles</p>
        </div>
    </div>

    <h3 class="mb-3">Choisis ton niveau :</h3>

    <div class="row g-4">
        <?php
            $colors = ['--mk-blue', '--mk-green', '--mk-orange', '--mk-purple', '--mk-pink'];
        ?>
        <?php foreach ($progress as $i => $p): ?>
            <?php $color = $colors[$i % count($colors)]; ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-mk p-4 text-center position-relative
                     <?= !$p['is_unlocked'] ? 'level-locked' : '' ?>">

                    <!-- Numero niveau -->
                    <div class="mb-3" style="font-size: 3rem; color: var(<?= $color ?>); font-family: var(--mk-font-title);">
                        <?= $p['level_order'] ?>
                    </div>

                    <h4><?= esc($p['level_name']) ?></h4>
                    <p class="text-muted small"><?= esc($p['level_description'] ?? '') ?></p>

                    <!-- Progression -->
                    <?php if ($p['is_unlocked']): ?>
                        <div class="progress progress-mk mb-3">
                            <?php
                                $pct = $p['passing_score'] > 0
                                    ? min(100, round(($p['best_score'] / $p['passing_score']) * 100))
                                    : 0;
                            ?>
                            <div class="progress-bar" style="width: <?= $pct ?>%;"><?= $pct ?>%</div>
                        </div>

                        <?php if ($p['is_completed']): ?>
                            <span class="badge bg-success mb-2">Complete !</span>
                        <?php endif; ?>

                        <a href="<?= base_url('game/play/' . $p['level_id']) ?>"
                           class="btn btn-mk btn-lg" style="background: var(<?= $color ?>); color: #fff;">
                            <?= $p['is_completed'] ? 'Rejouer' : 'Jouer' ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-4">
        <a href="<?= base_url('parent/dashboard') ?>" class="btn btn-outline-secondary">Retour au tableau de bord</a>
    </div>
</div>
<?= $this->endSection() ?>
