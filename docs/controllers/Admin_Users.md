# Controller Admin\Users - MathKids

## Fichier

`app/Controllers/Admin/Users.php`

## Description

Gestion des utilisateurs (parents et admins) cote administrateur, avec DataTables server-side.

## Dependances

- `App\Models\UserModel`
- `App\Models\ChildModel`

## Methodes

### index()
- **Route** : GET `/admin/users`
- **Description** : Affiche la page avec DataTables (chargement server-side via AJAX)
- **Vue** : `admin/users/index.php`

### ajaxList()
- **Route** : POST `/admin/users/ajax-list`
- **Type** : AJAX → JSON (format DataTables server-side)
- **Parametres** : draw, start, length, search, order (standard DataTables)
- **Retour** : `{draw, recordsTotal, recordsFiltered, data[]}`

### view($userId)
- **Route** : GET `/admin/users/view/(:num)`
- **Donnees** : utilisateur + liste de ses enfants
- **Vue** : `admin/users/view.php`

### toggleActive($userId)
- **Route** : POST `/admin/users/toggle-active/(:num)`
- **Type** : AJAX → JSON
- **Action** : inverse `is_active` (0↔1)
- **Retour** : `{success, message}`

### delete($userId)
- **Route** : POST `/admin/users/delete/(:num)`
- **Type** : AJAX → JSON
- **Securite** : ne peut pas supprimer son propre compte
- **Retour** : `{success, message}`
