# Controller Parent\Progression - MathKids

## Fichier

`app/Controllers/Parent/Progression.php`

## Description

Suivi de la progression d'un enfant : niveaux, historique, badges.

## Dependances

- `App\Models\ChildModel`
- `App\Models\ChildLevelProgressModel`
- `App\Models\GameSessionModel`
- `App\Models\ChildBadgeModel`
- `App\Models\BadgeModel`
- `App\Models\LevelModel`

## Methodes

### index($childId)
- **Route** : GET `/parent/progression/(:num)`
- **Description** : Vue d'ensemble de la progression avec stats globales et barres par niveau
- **Vue** : `parent/progression/index.php`

### levelDetail($childId, $levelId)
- **Route** : GET `/parent/progression/(:num)/level/(:num)`
- **Description** : Historique des sessions pour un niveau specifique
- **Vue** : `parent/progression/level_detail.php`

### history($childId)
- **Route** : GET `/parent/progression/(:num)/history`
- **Description** : Historique complet de toutes les sessions
- **Vue** : `parent/progression/history.php`

### badges($childId)
- **Route** : GET `/parent/progression/(:num)/badges`
- **Description** : Collection de badges (gagnes et verrouilles)
- **Vue** : `parent/progression/badges.php`
