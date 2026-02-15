/**
 * drag-drop.js
 *
 * Gere le drag & drop pour le niveau 5 (tri de formes geometriques).
 * Utilise jQuery UI Draggable et Droppable.
 */

/**
 * Initialise le drag & drop sur les items et les zones.
 * Appelee par le GameEngine apres le rendu du drag_drop.
 */
function initDragDrop() {
    var matchedCount = 0;
    var totalItems = $('#dragItems .drag-item').length;

    // Rendre les items draggables
    $('#dragItems .drag-item').draggable({
        revert: 'invalid',
        cursor: 'grabbing',
        zIndex: 1000,
        opacity: 0.8,
        start: function () {
            $(this).css('transform', 'scale(1.1)');
            if (typeof SoundManager !== 'undefined') {
                SoundManager.play('click');
            }
        },
        stop: function () {
            $(this).css('transform', 'scale(1)');
        }
    });

    // Rendre les zones droppables
    $('#dropTargets .drop-target').droppable({
        accept: '.drag-item',
        tolerance: 'pointer',
        over: function () {
            $(this).addClass('ui-droppable-hover');
        },
        out: function () {
            $(this).removeClass('ui-droppable-hover');
        },
        drop: function (event, ui) {
            var $item = ui.draggable;
            var $target = $(this);
            var itemZone = $item.data('zone');
            var targetZone = $target.data('zone');

            $target.removeClass('ui-droppable-hover');

            if (itemZone === targetZone) {
                // Bonne zone : fixer l'item
                $item.draggable('disable')
                     .css({
                         position: 'relative',
                         top: 0,
                         left: 0,
                         margin: '5px'
                     })
                     .appendTo($target)
                     .addClass('correct-glow');

                $target.addClass('matched');

                matchedCount++;

                if (typeof SoundManager !== 'undefined') {
                    SoundManager.play('star_collect');
                }

                // Tous les items sont places ?
                if (matchedCount >= totalItems) {
                    $('#btnValidateDrag').show();
                }
            } else {
                // Mauvaise zone : revert + shake
                $item.addClass('wrong-shake');
                setTimeout(function () {
                    $item.removeClass('wrong-shake');
                }, 500);

                if (typeof SoundManager !== 'undefined') {
                    SoundManager.play('wrong');
                }
            }
        }
    });
}
