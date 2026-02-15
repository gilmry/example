# GameSessionModel - MathKids

## Fichier
`app/Models/GameSessionModel.php`

## Table
`game_sessions`

## Description
Gere les sessions de jeu. Fournit des methodes pour creer, completer et consulter les sessions.

## Champs autorises
`child_id`, `level_id`, `started_at`, `completed_at`, `total_score`, `total_questions`, `correct_answers`, `duration_seconds`

## Methodes

### getRecentForChild(int $childId, int $limit = 10): array
Sessions recentes d'un enfant avec nom du niveau (JOIN levels).

### getByChildAndLevel(int $childId, int $levelId): array
Sessions d'un enfant pour un niveau donne.

### getStatsForChild(int $childId): array
Stats globales : total_points, total_correct, total_answered, total_sessions.

### getSessionsByChild(int $childId): array
Toutes les sessions d'un enfant avec nom du niveau.

### getGlobalStats(): array
Stats globales admin : total_sessions, total_correct, total_questions, active_children, global_rate.

### getSuccessRateByLevel(): array
Taux de reussite par niveau (pour stats admin).
