# ChildLevelProgressModel - MathKids

## Fichier
`app/Models/ChildLevelProgressModel.php`

## Table
`child_level_progress`

## Description
Gere la progression de chaque enfant dans chaque niveau (deverrouillage, meilleur score).

## Champs autorises
`child_id`, `level_id`, `is_unlocked`, `best_score`, `attempts_count`, `completed_at`

## Methodes

### getProgressForChild(int $childId): array
Retourne la progression de l'enfant pour tous les niveaux (JOIN levels).

### unlockNextLevel(int $childId, int $currentLevelOrder): bool
Deverrouille le niveau suivant si le score minimum est atteint.
