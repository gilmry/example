# Controller Admin\Dashboard - MathKids

## Fichier

`app/Controllers/Admin/Dashboard.php`

## Description

Tableau de bord administrateur : statistiques globales, utilisateurs recents, sessions recentes.

## Dependances

- `App\Models\UserModel`
- `App\Models\GameSessionModel`
- `App\Models\ChildModel`

## Methodes

### index()
- **Route** : GET `/admin/dashboard`
- **Donnees** : total utilisateurs, total enfants, total sessions, taux reussite global, 5 derniers users, 5 dernieres sessions
- **Vue** : `admin/dashboard.php`
