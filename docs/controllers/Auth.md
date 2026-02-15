# Controller Auth - MathKids

## Fichier

`app/Controllers/Auth.php`

## Description

Gere l'authentification : inscription, connexion, deconnexion, mot de passe oublie, reinitialisation.

## Dependances

- `App\Models\UserModel`
- Session CI4

## Methodes

### register()
- **Route** : GET/POST `/auth/register`
- **Description** : Affiche le formulaire d'inscription et traite la soumission
- **Validation** : name (min 2), email (valid/unique), password (min 6), password_confirm (match)
- **Securite** : `password_hash()` bcrypt, role force a 'parent'
- **Succes** : connexion auto + redirection vers `/parent/dashboard`

### checkEmail()
- **Route** : POST `/auth/check-email`
- **Description** : Verification AJAX de l'unicite de l'email
- **Retour** : JSON `{available: true/false}`
- **Utilise par** : `public/js/auth.js` (debounce 500ms sur blur)

### login()
- **Route** : GET/POST `/auth/login`
- **Description** : Affiche le formulaire et traite la connexion
- **Verification** : `password_verify()`, compte actif (`is_active = 1`)
- **Session** : stocke user_id, user_email, user_role, user_name, logged_in
- **Redirection** : admin → `/admin/dashboard`, parent → `/parent/dashboard`

### logout()
- **Route** : GET `/auth/logout`
- **Description** : Detruit la session et redirige vers `/auth/login`

### forgotPassword()
- **Route** : GET/POST `/auth/forgot-password`
- **Description** : Genere un token de reinitialisation (valide 1h)
- **Token** : `bin2hex(random_bytes(32))`, stocke en BDD avec expiration
- **Dev** : affiche le lien de reinitialisation directement (pas d'envoi email)

### resetPassword()
- **Route** : GET/POST `/auth/reset-password/(:any)`
- **Description** : Valide le token et permet de changer le mot de passe
- **Verification** : token valide + non expire (`reset_expires > NOW()`)
- **Succes** : met a jour le mdp, efface le token, redirige vers login
