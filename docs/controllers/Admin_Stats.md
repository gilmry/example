# Controller Admin\Stats - MathKids

## Fichier

`app/Controllers/Admin/Stats.php`

## Description

Statistiques globales et par niveau pour l'administration.

## Dependances

- `App\Models\GameSessionModel`
- `App\Models\LevelModel`
- `App\Models\ChildModel`

## Methodes

### index()
- **Route** : GET `/admin/stats`
- **Donnees** : taux reussite par niveau, top 10 enfants, lien export CSV
- **Vue** : `admin/stats/index.php`

### ajaxGlobalStats()
- **Route** : GET `/admin/stats/ajax-global`
- **Type** : AJAX → JSON
- **Retour** : `{total_sessions, active_children, global_rate, total_correct, total_questions}`

### levelStats($levelId)
- **Route** : GET `/admin/stats/level/(:num)`
- **Donnees** : exercices les plus difficiles (taux d'erreur), sessions recentes du niveau
- **Vue** : `admin/stats/level_detail.php`

### exportCsv()
- **Route** : GET `/admin/stats/export-csv`
- **Description** : Exporte toutes les sessions completees en fichier CSV
- **Colonnes** : enfant, niveau, date, score, bonnes reponses, total, duree
- **Headers** : `Content-Type: text/csv`, `Content-Disposition: attachment`
