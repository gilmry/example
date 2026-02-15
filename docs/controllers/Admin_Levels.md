# Controller Admin\Levels - MathKids

## Fichier

`app/Controllers/Admin/Levels.php`

## Description

Gestion des niveaux de jeu : configuration et activation/desactivation.

## Dependances

- `App\Models\LevelModel`

## Methodes

### index()
- **Route** : GET `/admin/levels`
- **Donnees** : tous les niveaux avec statistiques (nombre exercices, sessions jouees, taux reussite)
- **Vue** : `admin/levels/index.php`

### edit($levelId)
- **Route** : GET/POST `/admin/levels/edit/(:num)`
- **Champs** : name, description, passing_score (0-100), min_age (4-12)
- **Vue** : `admin/levels/edit.php`

### toggleEnabled($levelId)
- **Route** : POST `/admin/levels/toggle-enabled/(:num)`
- **Type** : AJAX → JSON
- **Action** : inverse `is_enabled` (0↔1)
- **Retour** : `{success, message}`
