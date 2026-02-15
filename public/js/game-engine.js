/**
 * game-engine.js
 *
 * Moteur de jeu MathKids.
 * Gere le chargement des exercices, la soumission des reponses,
 * les animations de feedback, les sons et la completion de session.
 */

// ===================== SOUND MANAGER (#125) =====================
var SoundManager = {
    sounds: {},
    enabled: true,

    /**
     * Precharge les fichiers sons.
     */
    preload: function () {
        var soundFiles = ['victory', 'encouragement', 'wrong', 'star_collect', 'click'];
        for (var i = 0; i < soundFiles.length; i++) {
            var audio = new Audio(baseUrl + 'sounds/' + soundFiles[i] + '.mp3');
            audio.preload = 'auto';
            this.sounds[soundFiles[i]] = audio;
        }
    },

    /**
     * Joue un son.
     */
    play: function (name) {
        if (!this.enabled || !this.sounds[name]) return;
        try {
            this.sounds[name].currentTime = 0;
            this.sounds[name].play().catch(function () {});
        } catch (e) {}
    }
};

// ===================== GAME ENGINE =====================
var GameEngine = {
    currentExercise: null,
    startTime: null,
    isProcessing: false,

    /**
     * Initialise le jeu et charge le premier exercice.
     */
    init: function () {
        SoundManager.preload();
        this.bindEvents();
        this.loadExercise();
    },

    /**
     * Attache les evenements.
     */
    bindEvents: function () {
        var self = this;

        // Soumission reponse input
        $('#btnSubmitInput').on('click', function () {
            var answer = $.trim($('#inputAnswer').val());
            if (answer !== '') {
                self.submitAnswer(answer);
            }
        });

        // Touche Entree pour input
        $('#inputAnswer').on('keypress', function (e) {
            if (e.which === 13) {
                $('#btnSubmitInput').trigger('click');
            }
        });

        // Validation drag & drop
        $('#btnValidateDrag').on('click', function () {
            self.submitAnswer('all_matched');
        });
    },

    // ===================== LOAD EXERCISE (#118) =====================

    /**
     * Charge l'exercice suivant via AJAX.
     */
    loadExercise: function () {
        var self = this;

        // Afficher le chargement
        $('#gameArea').hide();
        $('#loadingZone').show();
        $('#feedbackZone').hide();

        $.ajax({
            url: gameConfig.nextExerciseUrl,
            type: 'POST',
            data: { [csrfName]: csrfHash },
            dataType: 'json',
            success: function (data) {
                $('#loadingZone').hide();
                $('#gameArea').show();

                if (data.finished) {
                    self.completeGame();
                    return;
                }

                if (data.error) {
                    alert(data.error);
                    return;
                }

                self.currentExercise = data;
                self.startTime = Date.now();
                self.renderExercise(data);
            },
            error: function () {
                $('#loadingZone').hide();
                alert('Erreur de chargement.');
            }
        });
    },

    /**
     * Affiche l'exercice selon son type.
     */
    renderExercise: function (exercise) {
        // MAJ compteur et progression
        $('#questionCounter').text('Question ' + exercise.current + ' / ' + exercise.total);
        var pct = ((exercise.current - 1) / exercise.total) * 100;
        $('#gameProgress').css('width', pct + '%');

        // Question
        $('#questionText').text(exercise.question_text);

        // Image
        if (exercise.image) {
            $('#questionImage').attr('src', exercise.image).show();
        } else {
            $('#questionImage').hide();
        }

        // Masquer toutes les zones
        $('#mcqZone, #inputZone, #dragDropZone').hide();

        // Afficher la zone appropriee
        switch (exercise.question_type) {
            case 'multiple_choice':
                this.renderMCQ(exercise.options);
                break;
            case 'input':
                this.renderInput();
                break;
            case 'drag_drop':
                this.renderDragDrop(exercise.drag_data);
                break;
        }

        SoundManager.play('click');
    },

    /**
     * Affiche les boutons QCM.
     */
    renderMCQ: function (options) {
        var self = this;
        var $zone = $('#mcqZone').empty().show();
        var colors = ['btn-mk-blue', 'btn-mk-green', 'btn-mk-orange', 'btn-mk-purple'];

        for (var i = 0; i < options.length; i++) {
            var $col = $('<div class="col-6 col-md-3"></div>');
            var $btn = $('<button class="btn btn-mk ' + colors[i % colors.length] + ' w-100 py-3"></button>')
                .text(options[i])
                .data('answer', options[i])
                .on('click', function () {
                    if (!self.isProcessing) {
                        self.submitAnswer($(this).data('answer'));
                    }
                });
            $col.append($btn);
            $zone.append($col);
        }
    },

    /**
     * Affiche la zone de saisie.
     */
    renderInput: function () {
        $('#inputZone').show();
        $('#inputAnswer').val('').focus();
    },

    /**
     * Affiche la zone drag & drop.
     */
    renderDragDrop: function (dragData) {
        $('#dragDropZone').show();
        $('#btnValidateDrag').hide();

        var $items = $('#dragItems').empty();
        var $targets = $('#dropTargets').empty();

        if (!dragData || !dragData.items || !dragData.targets) return;

        // Creer les items draggables (melanges)
        var shuffledItems = dragData.items.slice();
        shuffledItems.sort(function () { return Math.random() - 0.5; });

        for (var i = 0; i < shuffledItems.length; i++) {
            var item = shuffledItems[i];
            var $item = $('<div class="drag-item" data-zone="' + item.id + '">' + item.label + '</div>');
            $items.append($item);
        }

        // Creer les zones droppables
        for (var j = 0; j < dragData.targets.length; j++) {
            var target = dragData.targets[j];
            var $col = $('<div class="col-md-' + Math.floor(12 / dragData.targets.length) + '"></div>');
            var $zone = $('<div class="drop-target" data-zone="' + target.id + '">' +
                '<span class="text-muted">' + target.label + '</span></div>');
            $col.append($zone);
            $targets.append($col);
        }

        // Initialiser jQuery UI drag & drop
        if (typeof initDragDrop === 'function') {
            initDragDrop();
        }
    },

    // ===================== SUBMIT ANSWER (#119) =====================

    /**
     * Soumet la reponse via AJAX.
     */
    submitAnswer: function (answer) {
        if (this.isProcessing) return;
        this.isProcessing = true;

        var self = this;
        var timeSpent = Math.round((Date.now() - this.startTime) / 1000);

        $.ajax({
            url: gameConfig.checkAnswerUrl,
            type: 'POST',
            data: {
                exercise_id: self.currentExercise.exercise_id,
                answer: answer,
                time_spent: timeSpent,
                [csrfName]: csrfHash
            },
            dataType: 'json',
            success: function (result) {
                self.showFeedback(result);
            },
            error: function () {
                alert('Erreur de verification.');
                self.isProcessing = false;
            }
        });
    },

    // ===================== SHOW FEEDBACK (#120) =====================

    /**
     * Affiche le feedback visuel et sonore.
     */
    showFeedback: function (result) {
        var self = this;
        var $feedback = $('#feedbackZone').show();
        var $message = $('#feedbackMessage');
        var $gameArea = $('#gameArea');

        if (result.is_correct) {
            // Bonne reponse
            $message.html('<span style="color: var(--mk-green);">Bravo ! +' + result.stars_earned + ' ⭐</span>');
            $gameArea.addClass('correct-glow');
            SoundManager.play('star_collect');

            // Animation etoile volante (#127)
            this.flyingStar();

            // MAJ compteur etoiles
            $('#starCount').text(result.total_stars);
        } else {
            // Mauvaise reponse
            $message.html('<span style="color: var(--mk-red);">Dommage ! La reponse etait : ' + result.correct_answer + '</span>');
            $gameArea.addClass('wrong-shake');
            SoundManager.play('wrong');
        }

        // Attendre 1.5s puis charger le prochain exercice
        setTimeout(function () {
            $gameArea.removeClass('correct-glow wrong-shake');
            $feedback.hide();
            self.isProcessing = false;
            self.loadNext();
        }, 1500);
    },

    // ===================== LOAD NEXT (#121) =====================

    /**
     * Charge l'exercice suivant.
     */
    loadNext: function () {
        this.loadExercise();
    },

    // ===================== COMPLETE GAME (#122) =====================

    /**
     * Complete la session de jeu via AJAX.
     */
    completeGame: function () {
        var self = this;

        $('#gameArea').hide();
        $('#loadingZone').show();

        $.ajax({
            url: gameConfig.completeSessionUrl,
            type: 'POST',
            data: { [csrfName]: csrfHash },
            dataType: 'json',
            success: function (result) {
                SoundManager.play('victory');

                // Rediriger vers la page de resultats
                setTimeout(function () {
                    window.location.href = gameConfig.resultsUrl + result.session_id;
                }, 1000);
            },
            error: function () {
                alert('Erreur lors de la finalisation.');
                window.location.href = baseUrl + 'parent/dashboard';
            }
        });
    },

    // ===================== FLYING STAR ANIMATION (#127) =====================

    /**
     * Anime une etoile volante vers le compteur.
     */
    flyingStar: function () {
        var $star = $('<div class="flying-star">⭐</div>');
        $star.css({
            top: $('#gameArea').offset().top + 100,
            left: $('#gameArea').offset().left + ($('#gameArea').width() / 2),
            fontSize: '2rem'
        });
        $('body').append($star);

        var $target = $('#starCount');
        var targetPos = $target.offset() || { top: 50, left: window.innerWidth - 100 };

        $star.animate({
            top: targetPos.top,
            left: targetPos.left,
            fontSize: '0.5rem',
            opacity: 0.3
        }, 800, function () {
            $star.remove();
        });
    }
};

// ===================== INIT =====================
$(document).ready(function () {
    if (typeof gameConfig !== 'undefined') {
        GameEngine.init();
    }
});
