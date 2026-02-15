<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Historique - <?= esc($child['name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Historique des parties de <?= esc($child['name']) ?></h2>
        <a href="<?= base_url("parent/progression/{$child['id']}") ?>" class="btn btn-outline-secondary">Retour</a>
    </div>

    <?php if (empty($sessions)): ?>
        <div class="card card-mk p-4 text-center">
            <p class="text-muted fs-5">Aucune partie jouee pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="card card-mk p-4">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Niveau</th>
                            <th>Score</th>
                            <th>Bonnes reponses</th>
                            <th>Taux</th>
                            <th>Duree</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessions as $s): ?>
                            <?php
                                $rate = $s['total_questions'] > 0
                                    ? round(($s['correct_answers'] / $s['total_questions']) * 100)
                                    : 0;
                            ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($s['started_at'])) ?></td>
                                <td><?= esc($s['level_name']) ?></td>
                                <td><?= $s['total_score'] ?></td>
                                <td><?= $s['correct_answers'] ?>/<?= $s['total_questions'] ?></td>
                                <td>
                                    <span class="badge <?= $rate >= 70 ? 'bg-success' : ($rate >= 50 ? 'bg-warning text-dark' : 'bg-danger') ?>">
                                        <?= $rate ?>%
                                    </span>
                                </td>
                                <td><?= $s['duration_seconds'] ? gmdate('i:s', $s['duration_seconds']) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
