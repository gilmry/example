# Controller Parent\Dashboard - MathKids

## Fichier

`app/Controllers/Parent/Dashboard.php`

## Description

Tableau de bord du parent : vue d'ensemble de tous ses enfants avec statistiques.

## Dependances

- `App\Models\ChildModel`
- `App\Models\GameSessionModel`

## Methodes

### index()
- **Route** : GET `/parent/dashboard`
- **Description** : Affiche les cards de chaque enfant avec stats rapides
- **Donnees par enfant** : nom, avatar, age, etoiles, sessions jouees, taux de reussite
- **Vue** : `parent/dashboard.php`
