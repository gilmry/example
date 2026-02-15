# Controller Admin\Exercises - MathKids

## Fichier

`app/Controllers/Admin/Exercises.php`

## Description

CRUD complet pour les exercices, avec DataTables server-side et upload d'images.

## Dependances

- `App\Models\ExerciseModel`
- `App\Models\LevelModel`

## Methodes

### index()
- **Route** : GET `/admin/exercises`
- **Description** : Page DataTables avec filtre par niveau
- **Vue** : `admin/exercises/index.php`

### ajaxList()
- **Route** : POST `/admin/exercises/ajax-list`
- **Type** : AJAX → JSON (DataTables server-side)
- **Filtres** : niveau (level_id), recherche texte, tri colonnes
- **Retour** : `{draw, recordsTotal, recordsFiltered, data[]}`

### create()
- **Route** : GET/POST `/admin/exercises/create`
- **Champs** : level_id, question_text, question_type, correct_answer, options (JSON), image (upload), drag_data (JSON), difficulty
- **Upload** : image sauvegardee dans `public/uploads/` (max 2MB, jpg/png/gif)
- **Vue** : `admin/exercises/create.php`

### edit($exerciseId)
- **Route** : GET/POST `/admin/exercises/edit/(:num)`
- **Vue** : `admin/exercises/edit.php`

### delete($exerciseId)
- **Route** : POST `/admin/exercises/delete/(:num)`
- **Type** : AJAX → JSON
- **Action** : supprime l'exercice et son image si existante
- **Retour** : `{success, message}`

### toggleActive($exerciseId)
- **Route** : POST `/admin/exercises/toggle-active/(:num)`
- **Type** : AJAX → JSON
- **Retour** : `{success, message}`
