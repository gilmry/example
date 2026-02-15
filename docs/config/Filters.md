# Configuration Filtres - MathKids

## Fichier

`app/Config/Filters.php`

## Alias enregistres

| Alias | Classe | Description |
|-------|--------|-------------|
| `auth` | `App\Filters\AuthFilter` | Verifie qu'un utilisateur est connecte et actif |
| `admin` | `App\Filters\AdminFilter` | Verifie que l'utilisateur a le role admin |
| `parent` | `App\Filters\ParentFilter` | Verifie que l'utilisateur a le role parent |

## Application par groupe de routes

| Groupe de routes | Filtres appliques |
|-----------------|-------------------|
| `/auth/*` | Aucun (public) |
| `/parent/*` | `auth` + `parent` |
| `/game/*` | `auth` + `parent` |
| `/admin/*` | `auth` + `admin` |

## Filtres globaux (CI4 par defaut)

- CSRF : active sur tous les POST (sauf AJAX qui envoient le token)
- Security Headers : desactive en dev, active en prod

## Comportement en cas d'echec

- **AuthFilter** : redirige vers `/auth/login`
- **AdminFilter** : redirige vers `/auth/login` (acces refuse)
- **ParentFilter** : redirige vers `/auth/login` (acces refuse)
