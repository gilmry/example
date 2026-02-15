<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc($level['name'] ?? 'Niveau') ?> - <?= esc($child['name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><?= esc($level['name'] ?? 'Niveau') ?></h2>
        <a href="<?= base_url("parent/progression/{$child['id']}") ?>" class="btn btn-outline-secondary">Retour</a>
    </div>

    <!-- Info niveau -->
    <div class="card card-mk p-4 mb-4">
        <div class="row">
            <div class="col-md-8">
                <h4>Enfant : <?= esc($child['name']) ?></h4>
                <p class="text-muted"><?= esc($level['description'] ?? '') ?></p>
            </div>
            <div class="col-md-4 text-center">
                <?php if ($levelProgress): ?>
                    <div style="font-size: 2.5rem; font-family: var(--mk-font-title); color: var(--mk-blue);">
                        <?= $levelProgress['best_score'] ?>
                    </div>
                    <small class="text-muted">Meilleur score</small>
                    <br>
                    <span class="badge <?= $levelProgress['is_completed'] ? 'bg-success' : 'bg-warning' ?> mt-2">
                        <?= $levelProgress['is_completed'] ? 'Complete' : 'En cours' ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Historique des sessions pour ce niveau -->
    <div class="card card-mk p-4">
        <h4 class="mb-3">Historique des parties</h4>
        <?php if (empty($sessions)): ?>
            <p class="text-muted">Aucune partie jouee pour ce niveau.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Score</th>
                            <th>Bonnes reponses</th>
                            <th>Duree</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessions as $s): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($s['started_at'])) ?></td>
                                <td><?= $s['total_score'] ?></td>
                                <td>
                                    <?= $s['correct_answers'] ?>/<?= $s['total_questions'] ?>
                                    <?php if ($s['total_questions'] > 0 && $s['correct_answers'] == $s['total_questions']): ?>
                                        <span class="badge bg-warning text-dark ms-1">Parfait !</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $s['duration_seconds'] ? gmdate('i:s', $s['duration_seconds']) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
