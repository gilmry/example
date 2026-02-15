# ExerciseModel - MathKids

## Fichier
`app/Models/ExerciseModel.php`

## Table
`exercises`

## Description
Gere les exercices rattaches aux niveaux.

## Champs autorises
`level_id`, `question_text`, `question_type`, `correct_answer`, `options`, `image_url`, `drag_data`, `difficulty`, `is_active`

## Methodes

### getByLevel(int $levelId): array
Recupere tous les exercices d'un niveau.

### getActiveByLevel(int $levelId): array
Recupere les exercices actifs d'un niveau.

### getRandomForLevel(int $levelId, int $limit = 10): array
Recupere N exercices aleatoires actifs pour un niveau (utilise pour les parties).
