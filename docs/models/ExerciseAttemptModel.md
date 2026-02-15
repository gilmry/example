# ExerciseAttemptModel - MathKids

## Fichier
`app/Models/ExerciseAttemptModel.php`

## Table
`exercise_attempts`

## Description
Gere les tentatives de reponse aux exercices.

## Champs autorises
`session_id`, `exercise_id`, `child_id`, `answer_given`, `is_correct`, `time_spent`, `stars_earned`, `attempted_at`

## Methodes

### getAttemptsBySession(int $sessionId): array
Toutes les tentatives d'une session avec details de l'exercice (JOIN exercises).

### countAttemptsForExercise(int $sessionId, int $exerciseId): int
Nombre de tentatives pour un exercice dans une session.
