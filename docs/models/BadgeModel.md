# BadgeModel - MathKids

## Fichier
`app/Models/BadgeModel.php`

## Table
`badges`

## Description
Gere les definitions de badges et la logique de verification/attribution.

## Champs autorises
`name`, `description`, `icon`, `criteria_type`, `criteria_value`

## Types de criteres

| criteria_type | Description | criteria_value |
|---------------|-------------|---------------|
| `level_complete` | Completer un niveau specifique | level_id |
| `stars_count` | Accumuler N etoiles au total | nombre d'etoiles |
| `perfect_score` | Obtenir 100% sur une session | level_id (0 = tout niveau) |
| `streak` | N bonnes reponses consecutives | nombre |

## Methodes

### getAll(): array
Retourne tous les badges disponibles.

### checkAndAward(int $childId, array $sessionData): array
Verifie tous les badges non encore gagnes et attribue ceux qui remplissent les criteres.
Retourne la liste des nouveaux badges gagnes.
