<?= $this->extend('layouts/game') ?>

<?= $this->section('title') ?><?= esc($level['name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-3">
    <!-- Barre de progression -->
    <div class="mb-3">
        <div class="d-flex justify-content-between mb-1">
            <small class="fw-bold" id="questionCounter">Question 1 / <?= $totalQuestions ?></small>
            <small class="fw-bold"><?= esc($level['name']) ?></small>
        </div>
        <div class="progress progress-mk">
            <div class="progress-bar" id="gameProgress" style="width: 0%;"></div>
        </div>
    </div>

    <!-- Zone de jeu -->
    <div class="card card-mk p-4" id="gameArea" style="min-height: 350px;">
        <!-- Question -->
        <div id="questionZone" class="text-center mb-4">
            <h3 id="questionText" style="font-family: var(--mk-font-title);"></h3>
            <img id="questionImage" src="" alt="" class="img-fluid mb-3" style="max-height: 200px; display: none;">
        </div>

        <!-- Zone reponse : QCM -->
        <div id="mcqZone" class="row g-3 justify-content-center" style="display: none;">
        </div>

        <!-- Zone reponse : Input -->
        <div id="inputZone" class="text-center" style="display: none;">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <input type="text" class="form-control form-mk text-center" id="inputAnswer"
                           placeholder="Ta reponse..." autocomplete="off"
                           style="font-size: 1.5rem; font-family: var(--mk-font-title);">
                    <button class="btn btn-mk btn-mk-green btn-lg mt-3" id="btnSubmitInput">Valider</button>
                </div>
            </div>
        </div>

        <!-- Zone reponse : Drag & Drop -->
        <div id="dragDropZone" style="display: none;">
            <div id="dragItems" class="d-flex flex-wrap gap-3 justify-content-center mb-4"></div>
            <div id="dropTargets" class="row g-3"></div>
            <div class="text-center mt-3">
                <button class="btn btn-mk btn-mk-green btn-lg" id="btnValidateDrag" style="display: none;">Valider</button>
            </div>
        </div>

        <!-- Feedback -->
        <div id="feedbackZone" class="text-center mt-3" style="display: none;">
            <div id="feedbackMessage" style="font-size: 1.5rem; font-family: var(--mk-font-title);"></div>
        </div>
    </div>

    <!-- Zone chargement -->
    <div id="loadingZone" class="text-center py-5" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Chargement...</span>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    var gameConfig = {
        sessionId: <?= $sessionId ?>,
        totalQuestions: <?= $totalQuestions ?>,
        nextExerciseUrl: baseUrl + 'game/next-exercise',
        checkAnswerUrl: baseUrl + 'game/check-answer',
        completeSessionUrl: baseUrl + 'game/complete-session',
        resultsUrl: baseUrl + 'game/results/'
    };
    // Demarrer le jeu quand tout est pret
    $(document).ready(function() {
        GameEngine.init(gameConfig);
    });
</script>
<script src="<?= base_url('js/drag-drop.js') ?>"></script>
<?= $this->endSection() ?>
