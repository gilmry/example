<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Stats - <?= esc($level['name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Statistiques : <?= esc($level['name']) ?></h2>
        <a href="<?= base_url('admin/stats') ?>" class="btn btn-outline-secondary">Retour</a>
    </div>

    <!-- Exercices les plus rates -->
    <div class="card card-mk p-4 mb-4">
        <h4 class="mb-3">Exercices les plus difficiles</h4>
        <?php if (empty($hardExercises)): ?>
            <p class="text-muted">Pas assez de donnees.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>Question</th><th>Tentatives</th><th>Erreurs</th><th>Taux d'erreur</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hardExercises as $e): ?>
                            <tr>
                                <td><?= esc(mb_substr($e['question_text'], 0, 60)) ?></td>
                                <td><?= $e['total_attempts'] ?></td>
                                <td><?= $e['wrong_count'] ?></td>
                                <td>
                                    <span class="badge <?= $e['error_rate'] >= 50 ? 'bg-danger' : 'bg-warning text-dark' ?>">
                                        <?= $e['error_rate'] ?>%
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sessions recentes -->
    <div class="card card-mk p-4">
        <h4 class="mb-3">Sessions recentes</h4>
        <?php if (empty($sessions)): ?>
            <p class="text-muted">Aucune session.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr><th>Enfant</th><th>Date</th><th>Score</th><th>Bonnes reponses</th><th>Duree</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessions as $s): ?>
                            <tr>
                                <td><?= esc($s['child_name']) ?></td>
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
</div>
<?= $this->endSection() ?>
