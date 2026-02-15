# Filtres de securite - MathKids

## Emplacement
`app/Filters/`

## AuthFilter (`AuthFilter.php`)

### Description
Verifie qu'un utilisateur est connecte et que son compte est toujours actif.

### Logique `before()`
1. Verifie que `session('user_id')` existe
2. Charge l'utilisateur depuis la BDD
3. Verifie que `is_active == 1`
4. Si echec : detruit la session, redirige vers `/auth/login`

### Applique a
Routes `/parent/*`, `/game/*`, `/admin/*`

---

## AdminFilter (`AdminFilter.php`)

### Description
Verifie que l'utilisateur connecte a le role `admin`.

### Logique `before()`
1. Verifie que `session('user_role') === 'admin'`
2. Si echec : redirige vers `/auth/login`

### Applique a
Routes `/admin/*`

---

## ParentFilter (`ParentFilter.php`)

### Description
Verifie que l'utilisateur connecte a le role `parent`.

### Logique `before()`
1. Verifie que `session('user_role') === 'parent'`
2. Si echec : redirige vers `/auth/login`

### Applique a
Routes `/parent/*`, `/game/*`
