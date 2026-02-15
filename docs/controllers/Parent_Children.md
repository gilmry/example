# Controller Parent\Children - MathKids

## Fichier

`app/Controllers/Parent/Children.php`

## Description

CRUD complet pour la gestion des profils enfants d'un parent.

## Dependances

- `App\Models\ChildModel`
- `App\Models\ChildLevelProgressModel`
- `App\Models\ChildBadgeModel`
- `App\Models\GameSessionModel`

## Methodes

### index()
- **Route** : GET `/parent/children`
- **Description** : Liste les enfants du parent connecte
- **Vue** : `parent/children/index.php`

### create()
- **Route** : GET/POST `/parent/children/create`
- **Validation** : name (min 2, max 100), age (4-12), avatar (optionnel, max 2MB, jpg/png)
- **Upload** : avatar sauvegarde dans `public/uploads/` avec nom unique
- **Side effects** : cree `child_level_progress` pour le niveau 1 (deverrouille)
- **Vue** : `parent/children/create.php`

### edit($childId)
- **Route** : GET/POST `/parent/children/edit/(:num)`
- **Securite** : verifie que l'enfant appartient au parent connecte
- **Vue** : `parent/children/edit.php`

### delete($childId)
- **Route** : POST `/parent/children/delete/(:num)`
- **Securite** : verifie que l'enfant appartient au parent
- **Cascade** : supprime sessions, tentatives, badges, progression (FK CASCADE)

### profile($childId)
- **Route** : GET `/parent/children/profile/(:num)`
- **Donnees** : enfant, progression par niveau, badges gagnes, sessions recentes
- **Vue** : `parent/children/profile.php`
