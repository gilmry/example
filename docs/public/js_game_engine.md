# JavaScript Game Engine - MathKids

## Fichier
`public/js/game-engine.js`

## Description
Moteur de jeu cote client. Gere le flux de jeu complet via AJAX sans rechargement de page.

## Objet GameEngine

### Proprietes (via `gameConfig`)
- `sessionId` : ID de la session en cours
- `totalQuestions` : nombre total d'exercices
- `levelName` : nom du niveau
- `csrfName` / `csrfHash` : token CSRF pour les requetes POST
- `baseUrl` : URL de base CI4

### Methodes

#### init(config)
Initialise le moteur avec la config, attache les event listeners, charge le premier exercice.

#### loadExercise()
Requete AJAX POST vers `/game/next-exercise`. Recupere l'exercice suivant ou detecte la fin.

#### renderExercise(exercise)
Dispatche vers le renderer adapte selon `question_type` :
- `multiple_choice` → `renderMCQ()`
- `input` → `renderInput()`
- `drag_drop` → `renderDragDrop()`

#### renderMCQ(exercise)
Genere des boutons pour chaque option. Click → `submitAnswer()`.

#### renderInput(exercise)
Genere un champ input numerique + bouton valider. Enter/Click → `submitAnswer()`.

#### renderDragDrop(exercise)
Genere les items et zones de depot depuis `drag_data` JSON. Appelle `initDragDrop()` (drag-drop.js).

#### submitAnswer(exerciseId, answer)
AJAX POST vers `/game/check-answer`. Affiche feedback, joue le son, anime etoile si correct.

#### showFeedback(isCorrect, correctAnswer, starsEarned, message)
Affiche un overlay de feedback (vert/rouge) pendant 1.5s avec message et etoiles.

#### loadNext()
Charge l'exercice suivant ou appelle `completeGame()`.

#### completeGame()
AJAX POST vers `/game/complete-session`. Affiche animation de fin, redirige vers results.

#### flyingStar()
Animation jQuery d'une etoile qui vole vers le compteur d'etoiles.

## Objet SoundManager

### Methodes

#### preload()
Precharge les 5 fichiers sons en memoire (`new Audio()`).

#### play(soundName)
Joue un son par nom : `victory`, `encouragement`, `wrong`, `star_collect`, `click`.
Gere les erreurs silencieusement (certains navigateurs bloquent l'autoplay).
