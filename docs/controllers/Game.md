# Controller Game - MathKids

## Fichier

`app/Controllers/Game.php`

## Description

Moteur de jeu : gere le flux complet d'une partie (selection niveau → exercices AJAX → resultats).

## Dependances

- `App\Models\ExerciseModel`
- `App\Models\GameSessionModel`
- `App\Models\ExerciseAttemptModel`
- `App\Models\ChildModel`
- `App\Models\ChildLevelProgressModel`
- `App\Models\BadgeModel`
- Session CI4 (`active_child_id`)

## Methodes

### index()
- **Route** : GET `/game/`
- **Description** : Affiche la selection de niveaux pour l'enfant actif
- **Donnees** : niveaux actifs + progression de l'enfant (verrouille/deverrouille)
- **Vue** : `game/level_select.php`

### play($levelId)
- **Route** : GET `/game/play/(:num)`
- **Description** : Cree une session de jeu et charge l'interface
- **Actions** : cree `game_sessions` row, charge exercices aleatoires, stocke IDs en session
- **Session** : `game_session_id`, `game_exercises` (tableau IDs), `game_current_index`
- **Vue** : `game/play.php` avec `gameConfig` JS (sessionId, totalQuestions, levelName, csrfName/Hash)

### nextExercise()
- **Route** : POST `/game/next-exercise`
- **Type** : AJAX → JSON
- **Retour** : `{success, exercise: {id, question_text, question_type, options, image_url, drag_data}, current, total}`
- **Fin** : `{success, finished: true}` quand tous les exercices ont ete poses

### checkAnswer()
- **Route** : POST `/game/check-answer`
- **Type** : AJAX → JSON
- **Parametres** : `exercise_id`, `answer`, `time_spent`
- **Logique** : compare avec `correct_answer`, calcule etoiles (3 si rapide, 2 si moyen, 1 si lent/faux partiel)
- **Retour** : `{success, is_correct, correct_answer, stars_earned, message}`
- **Side effects** : cree `exercise_attempts` row, met a jour compteurs session

### completeSession()
- **Route** : POST `/game/complete-session`
- **Type** : AJAX → JSON
- **Logique** :
  1. Finalise la session (completed_at, duration_seconds, scores)
  2. Met a jour `total_stars` de l'enfant
  3. Met a jour `child_level_progress` (best_score, attempts_count)
  4. Verifie deverrouillage niveau suivant (si score >= passing_score)
  5. Verifie et attribue badges via `BadgeModel::checkAndAward()`
- **Retour** : `{success, session_id, total_score, stars_earned, badges_earned[], level_unlocked}`

### results($sessionId)
- **Route** : GET `/game/results/(:num)`
- **Description** : Affiche le recapitulatif d'une session terminee
- **Donnees** : session, tentatives avec details, badges gagnes
- **Vue** : `game/results.php`
