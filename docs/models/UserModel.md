# UserModel - MathKids

## Fichier
`app/Models/UserModel.php`

## Table
`users`

## Description
Gere les comptes utilisateurs (parents et admin). Inclut les regles de validation CI4.

## Champs autorises
`name`, `email`, `password`, `role`, `is_active`, `reset_token`, `reset_expires`

## Regles de validation
- **name** : requis, min 2, max 100
- **email** : requis, email valide, unique (is_unique[users.email])
- **password** : requis, min 6
- **role** : requis, in_list[parent,admin]

## Methodes

### findByEmail(string $email): ?array
Cherche un utilisateur par email. Utilisee pour login et verification unicite.

### findByResetToken(string $token): ?array
Cherche un utilisateur par token de reinitialisation. Utilisee pour reset password.
