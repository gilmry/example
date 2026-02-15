<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Resultats<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="text-center mb-4">
        <!-- Avatar -->
        <?php if ($child['avatar']): ?>
            <img src="<?= base_url('uploads/avatars/' . $child['avatar']) ?>"
                 class="avatar-circle avatar-circle-lg mb-3" alt="<?= esc($child['name']) ?>">
        <?php else: ?>
            <div class="avatar-circle avatar-circle-lg mx-auto mb-3 d-flex align-items-center justify-content-center"
                 style="background: var(--mk-blue); color: #fff; font-size: 2.5rem; font-family: var(--mk-font-title);">
                <?= strtoupper(substr($child['name'], 0, 1)) ?>
            </div>
        <?php endif; ?>

        <h2>Bravo <?= esc($child['name']) ?> !</h2>
        <p class="text-muted"><?= esc($level['name']) ?></p>
    </div>

    <!-- Score -->
    <div class="row g-3 justify-content-center mb-4">
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <div style="font-size: 2.5rem; font-family: var(--mk-font-title); color: var(--mk-yellow);">
                    <?= $session['total_score'] ?>
                </div>
                <small class="text-muted">Points</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <div style="font-size: 2.5rem; font-family: var(--mk-font-title); color: var(--mk-green);">
                    <?= $session['correct_answers'] ?>/<?= $session['total_questions'] ?>
                </div>
                <small class="text-muted">Bonnes reponses</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <?php
                    $rate = $session['total_questions'] > 0
                        ? round(($session['correct_answers'] / $session['total_questions']) * 100)
                        : 0;
                ?>
                <div style="font-size: 2.5rem; font-family: var(--mk-font-title); color: var(--mk-blue);">
                    <?= $rate ?>%
                </div>
                <small class="text-muted">Reussite</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-mk p-3 text-center">
                <div style="font-size: 2.5rem; font-family: var(--mk-font-title); color: var(--mk-purple);">
                    <?= $session['duration_seconds'] ? gmdate('i:s', $session['duration_seconds']) : '-' ?>
                </div>
                <small class="text-muted">Duree</small>
            </div>
        </div>
    </div>

    <!-- Detail des reponses -->
    <div class="card card-mk p-4 mb-4">
        <h4 class="mb-3">Detail des reponses</h4>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr><th>#</th><th>Question</th><th>Ta reponse</th><th>Bonne reponse</th><th>Resultat</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($attempts as $i => $a): ?>
                        <tr class="<?= $a['is_correct'] ? 'table-success' : 'table-danger' ?>">
                            <td><?= $i + 1 ?></td>
                            <td><?= esc(mb_substr($a['question_text'], 0, 50)) ?></td>
                            <?php if ($a['question_type'] === 'drag_drop'): ?>
                                <td colspan="2" class="text-center fst-italic">Glisser-deposer</td>
                            <?php else: ?>
                                <td><?= esc($a['answer_given']) ?></td>
                                <td><?= esc($a['correct_answer']) ?></td>
                            <?php endif; ?>
                            <td>
                                <?php if ($a['is_correct']): ?>
                                    <span class="badge bg-success">Correct !</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Incorrect</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Actions -->
    <div class="text-center">
        <a href="<?= base_url('game/play/' . $session['level_id']) ?>"
           class="btn btn-mk btn-mk-green btn-lg me-2">Rejouer</a>
        <a href="<?= base_url('game/index/' . $child['id']) ?>"
           class="btn btn-mk btn-mk-blue btn-lg me-2">Autres niveaux</a>
        <a href="<?= base_url('parent/dashboard') ?>"
           class="btn btn-outline-secondary btn-lg">Tableau de bord</a>
    </div>
</div>
<?= $this->endSection() ?>
