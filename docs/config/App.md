# Configuration App - MathKids

## Fichier

`app/Config/App.php` + `.env`

## Parametres principaux

| Parametre | Valeur | Description |
|-----------|--------|-------------|
| `baseURL` | `http://localhost/mathkids_example/public/` | URL de base |
| `CI_ENVIRONMENT` | `development` | Mode developpement (affiche les erreurs) |
| `indexPage` | `''` | URL propres (pas de index.php) |
| `defaultLocale` | `fr` | Langue francaise |
| `timezone` | `Europe/Paris` | Fuseau horaire |

## Variables .env

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost/mathkids_example/public/'
database.default.hostname = localhost
database.default.database = mathkids_db
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.charset = utf8mb4
```

## Session

Configuration session dans `app/Config/App.php` :
- Driver : `FileHandler` (fichiers)
- Expiration : 7200 secondes (2h)
- Variables session utilisees : `user_id`, `user_email`, `user_role`, `user_name`, `logged_in`
