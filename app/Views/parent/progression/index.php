<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Progression de <?= esc($child['name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- En-tete -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Progression de <?= esc($child['name']) ?></h2>
        <a href="<?= base_url('parent/dashboard') ?>" class="btn btn-outline-secondary">Retour</a>
    </div>

    <!-- Stats globales -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <div style="font-size: 2rem; font-family: var(--mk-font-title); color: var(--mk-yellow);">
                    <?= $child['total_stars'] ?>
                </div>
                <small class="text-muted">Etoiles</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <div style="font-size: 2rem; font-family: var(--mk-font-title); color: var(--mk-blue);">
                    <?= $stats['total_sessions'] ?? 0 ?>
                </div>
                <small class="text-muted">Parties jouees</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <?php
                    $totalAnswered = $stats['total_answered'] ?? 0;
                    $totalCorrect  = $stats['total_correct'] ?? 0;
                    $rate = $totalAnswered > 0 ? round(($totalCorrect / $totalAnswered) * 100) : 0;
                ?>
                <div style="font-size: 2rem; font-family: var(--mk-font-title); color: var(--mk-green);">
                    <?= $rate ?>%
                </div>
                <small class="text-muted">Taux de reussite</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <div style="font-size: 2rem; font-family: var(--mk-font-title); color: var(--mk-purple);">
                    <?= $stats['total_points'] ?? 0 ?>
                </div>
                <small class="text-muted">Points totaux</small>
            </div>
        </div>
    </div>

    <!-- Progression par niveau -->
    <div class="card card-mk p-4 mb-4">
        <h4 class="mb-3">Niveaux</h4>
        <?php if (empty($progress)): ?>
            <p class="text-muted">Aucune donnee de progression.</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($progress as $p): ?>
                    <div class="col-md-6">
                        <div class="card p-3 <?= !$p['is_unlocked'] ? 'level-locked position-relative' : '' ?>">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0"><?= esc($p['level_name']) ?></h5>
                                <?php if ($p['is_completed']): ?>
                                    <span class="badge bg-success">Complete</span>
                                <?php elseif ($p['is_unlocked']): ?>
                                    <span class="badge bg-primary">En cours</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Verrouille</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted small mb-2"><?= esc($p['level_description'] ?? '') ?></p>
                            <div class="progress progress-mk mb-2">
                                <?php
                                    $pct = $p['passing_score'] > 0
                                        ? min(100, round(($p['best_score'] / $p['passing_score']) * 100))
                                        : 0;
                                ?>
                                <div class="progress-bar" style="width: <?= $pct ?>%;"><?= $pct ?>%</div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <small>Meilleur : <?= $p['best_score'] ?> pts</small>
                                <small><?= $p['attempts_count'] ?> tentatives</small>
                            </div>
                            <?php if ($p['is_unlocked']): ?>
                                <a href="<?= base_url("parent/progression/level/{$child['id']}/{$p['level_id']}") ?>"
                                   class="btn btn-mk btn-mk-blue btn-sm mt-2">Details</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Liens rapides -->
    <div class="d-flex gap-2">
        <a href="<?= base_url("parent/progression/{$child['id']}/history") ?>"
           class="btn btn-mk btn-mk-orange">Historique complet</a>
        <a href="<?= base_url("parent/progression/{$child['id']}/badges") ?>"
           class="btn btn-mk btn-mk-purple">Badges</a>
    </div>
</div>
<?= $this->endSection() ?>
