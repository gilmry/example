# LevelModel - MathKids

## Fichier
`app/Models/LevelModel.php`

## Table
`levels`

## Description
Gere les 5 niveaux de jeu.

## Champs autorises
`name`, `description`, `level_order`, `is_enabled`, `min_age`, `passing_score`

## Methodes

### getEnabledLevels(): array
Retourne les niveaux actifs tries par level_order.

### getAllWithStats(): array
Retourne tous les niveaux avec statistiques (nombre exercices, sessions, taux reussite).
