# Migrations - MathKids

## Emplacement

`app/Database/Migrations/`

## Liste des migrations

Les migrations sont executees dans l'ordre chronologique via :
```bash
php spark migrate
```

| Migration | Table | Description |
|-----------|-------|-------------|
| `2024-01-01-000001_CreateUsersTable` | users | Comptes utilisateurs (parents/admin) |
| `2024-01-01-000002_CreateChildrenTable` | children | Profils enfants (FK → users) |
| `2024-01-01-000003_CreateLevelsTable` | levels | 5 niveaux de jeu |
| `2024-01-01-000004_CreateExercisesTable` | exercises | Exercices par niveau (FK → levels) |
| `2024-01-01-000005_CreateGameSessionsTable` | game_sessions | Sessions de jeu (FK → children, levels) |
| `2024-01-01-000006_CreateExerciseAttemptsTable` | exercise_attempts | Tentatives (FK → sessions, exercises, children) |
| `2024-01-01-000007_CreateBadgesTable` | badges | Definitions des badges |
| `2024-01-01-000008_CreateChildBadgesTable` | child_badges | Badges gagnes (FK → children, badges) |
| `2024-01-01-000009_CreateChildLevelProgressTable` | child_level_progress | Progression par niveau (FK → children, levels) |

## Seeders

`app/Database/Seeds/`

Execution :
```bash
php spark db:seed MainSeeder
```

| Seeder | Description |
|--------|-------------|
| `AdminSeeder` | Cree le compte admin (admin@mathkids.com / admin123) |
| `ParentSeeder` | Cree 2 parents + 4 enfants de test |
| `LevelSeeder` | Cree les 5 niveaux de jeu |
| `ExerciseSeeder` | Cree 45 exercices (environ 10 par niveau) |
| `BadgeSeeder` | Cree 9 definitions de badges |
| `DemoSessionSeeder` | Cree des sessions de jeu de demonstration |
| `MainSeeder` | Execute tous les seeders dans l'ordre |

## Commandes utiles

```bash
# Lancer les migrations
php spark migrate

# Rollback
php spark migrate:rollback

# Seed
php spark db:seed MainSeeder

# Reset complet (rollback + migrate + seed)
php spark migrate:rollback
php spark migrate
php spark db:seed MainSeeder
```
