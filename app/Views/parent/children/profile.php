<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Profil de <?= esc($child['name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <!-- En-tete profil -->
    <div class="card card-mk p-4 mb-4">
        <div class="row align-items-center">
            <div class="col-auto">
                <?php if ($child['avatar']): ?>
                    <img src="<?= base_url('uploads/avatars/' . $child['avatar']) ?>"
                         alt="<?= esc($child['name']) ?>" class="avatar-circle avatar-circle-lg">
                <?php else: ?>
                    <div class="avatar-circle avatar-circle-lg d-flex align-items-center justify-content-center"
                         style="background: var(--mk-blue); color: #fff; font-size: 2.5rem; font-family: var(--mk-font-title);">
                        <?= strtoupper(substr($child['name'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col">
                <h2 class="mb-1"><?= esc($child['name']) ?></h2>
                <p class="text-muted mb-1"><?= esc($child['age']) ?> ans</p>
                <p class="star-counter mb-0">⭐ <?= $child['total_stars'] ?> etoiles</p>
            </div>
            <div class="col-auto">
                <a href="<?= base_url('parent/children/edit/' . $child['id']) ?>"
                   class="btn btn-mk btn-mk-orange btn-sm">Modifier</a>
                <a href="<?= base_url('parent/progression/' . $child['id']) ?>"
                   class="btn btn-mk btn-mk-blue btn-sm">Progression</a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Progression par niveau -->
        <div class="col-md-8">
            <div class="card card-mk p-4">
                <h4 class="mb-3">Progression par niveau</h4>
                <?php if (empty($progress)): ?>
                    <p class="text-muted">Aucune progression pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($progress as $p): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong><?= esc($p['level_name']) ?></strong>
                                <span>
                                    <?php if ($p['is_completed']): ?>
                                        <span class="badge bg-success">Complete</span>
                                    <?php elseif ($p['is_unlocked']): ?>
                                        <span class="badge bg-primary">En cours</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Verrouille</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="progress progress-mk">
                                <?php
                                    $pct = $p['passing_score'] > 0
                                        ? min(100, round(($p['best_score'] / $p['passing_score']) * 100))
                                        : 0;
                                ?>
                                <div class="progress-bar" style="width: <?= $pct ?>%;"><?= $pct ?>%</div>
                            </div>
                            <small class="text-muted">
                                Meilleur score : <?= $p['best_score'] ?> | Tentatives : <?= $p['attempts_count'] ?>
                            </small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Badges -->
        <div class="col-md-4">
            <div class="card card-mk p-4">
                <h4 class="mb-3">Badges gagnes</h4>
                <?php if (empty($badges)): ?>
                    <p class="text-muted">Aucun badge pour le moment.</p>
                <?php else: ?>
                    <div class="d-flex flex-wrap gap-3 justify-content-center">
                        <?php foreach ($badges as $badge): ?>
                            <div class="text-center" title="<?= esc($badge['description']) ?>">
                                <img src="<?= base_url('images/badges/' . $badge['image']) ?>"
                                     alt="<?= esc($badge['name']) ?>" class="badge-mk">
                                <small class="d-block mt-1"><?= esc($badge['name']) ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Dernieres sessions -->
    <div class="card card-mk p-4 mt-4">
        <h4 class="mb-3">Dernieres parties</h4>
        <?php if (empty($sessions)): ?>
            <p class="text-muted">Aucune partie jouee.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Niveau</th>
                            <th>Date</th>
                            <th>Score</th>
                            <th>Bonnes reponses</th>
                            <th>Duree</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessions as $s): ?>
                            <tr>
                                <td><?= esc($s['level_name']) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($s['started_at'])) ?></td>
                                <td><?= $s['total_score'] ?></td>
                                <td><?= $s['correct_answers'] ?>/<?= $s['total_questions'] ?></td>
                                <td><?= $s['duration_seconds'] ? gmdate('i:s', $s['duration_seconds']) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-3">
        <a href="<?= base_url('parent/children') ?>" class="btn btn-outline-secondary">Retour a la liste</a>
    </div>
</div>
<?= $this->endSection() ?>
