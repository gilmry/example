# Schema de la base de donnees - MathKids

## Base de donnees

- **Nom** : `mathkids_db`
- **Charset** : utf8mb4
- **Collation** : utf8mb4_general_ci
- **Moteur** : InnoDB (pour le support des FK)

## Tables (9)

### users
Stocke les comptes utilisateurs (parents et admin).

| Colonne | Type | Description |
|---------|------|-------------|
| id | INT AUTO_INCREMENT | Cle primaire |
| name | VARCHAR(100) | Nom complet |
| email | VARCHAR(150) UNIQUE | Adresse email (login) |
| password | VARCHAR(255) | Mot de passe hashe (bcrypt) |
| role | ENUM('parent','admin') | Role utilisateur |
| is_active | TINYINT(1) DEFAULT 1 | Compte actif/desactive |
| reset_token | VARCHAR(255) NULL | Token reinitialisation mdp |
| reset_expires | DATETIME NULL | Expiration du token |
| created_at | DATETIME | Date de creation |
| updated_at | DATETIME | Date de modification |

### children
Profils des enfants, lies a un parent.

| Colonne | Type | Description |
|---------|------|-------------|
| id | INT AUTO_INCREMENT | Cle primaire |
| parent_id | INT | FK → users.id (ON DELETE CASCADE) |
| name | VARCHAR(100) | Prenom de l'enfant |
| age | INT | Age (4-12) |
| avatar | VARCHAR(255) NULL | Chemin avatar upload |
| total_stars | INT DEFAULT 0 | Etoiles cumulees |
| created_at | DATETIME | Date de creation |
| updated_at | DATETIME | Date de modification |

### levels
Les 5 niveaux de jeu.

| Colonne | Type | Description |
|---------|------|-------------|
| id | INT AUTO_INCREMENT | Cle primaire |
| name | VARCHAR(100) | Nom du niveau |
| description | TEXT NULL | Description |
| level_order | INT | Ordre d'affichage (1-5) |
| is_enabled | TINYINT(1) DEFAULT 1 | Niveau actif |
| min_age | INT DEFAULT 4 | Age minimum recommande |
| passing_score | INT DEFAULT 70 | Score minimum pour reussir (%) |

### exercises
Exercices rattaches a un niveau.

| Colonne | Type | Description |
|---------|------|-------------|
| id | INT AUTO_INCREMENT | Cle primaire |
| level_id | INT | FK → levels.id (ON DELETE CASCADE) |
| question_text | TEXT | Enonce de la question |
| question_type | ENUM('multiple_choice','input','drag_drop') | Type de question |
| correct_answer | VARCHAR(255) | Reponse correcte |
| options | JSON NULL | Options QCM (tableau JSON) |
| image_url | VARCHAR(255) NULL | Image illustrative |
| drag_data | JSON NULL | Donnees drag & drop (niveau 5) |
| difficulty | ENUM('easy','medium','hard') DEFAULT 'easy' | Difficulte |
| is_active | TINYINT(1) DEFAULT 1 | Exercice actif |

### game_sessions
Sessions de jeu (une par partie jouee).

| Colonne | Type | Description |
|---------|------|-------------|
| id | INT AUTO_INCREMENT | Cle primaire |
| child_id | INT | FK → children.id (ON DELETE CASCADE) |
| level_id | INT | FK → levels.id |
| started_at | DATETIME | Debut de session |
| completed_at | DATETIME NULL | Fin de session (NULL = en cours) |
| total_score | INT DEFAULT 0 | Score total |
| total_questions | INT DEFAULT 0 | Nombre de questions posees |
| correct_answers | INT DEFAULT 0 | Nombre de bonnes reponses |
| duration_seconds | INT NULL | Duree en secondes |

### exercise_attempts
Chaque tentative de reponse a un exercice.

| Colonne | Type | Description |
|---------|------|-------------|
| id | INT AUTO_INCREMENT | Cle primaire |
| session_id | INT | FK → game_sessions.id (ON DELETE CASCADE) |
| exercise_id | INT | FK → exercises.id |
| child_id | INT | FK → children.id |
| answer_given | VARCHAR(255) | Reponse donnee |
| is_correct | TINYINT(1) | Correcte ou non |
| time_spent | INT NULL | Temps de reponse (secondes) |
| stars_earned | INT DEFAULT 0 | Etoiles gagnees (0-3) |
| attempted_at | DATETIME | Horodatage |

### badges
Definitions des badges disponibles.

| Colonne | Type | Description |
|---------|------|-------------|
| id | INT AUTO_INCREMENT | Cle primaire |
| name | VARCHAR(100) | Nom du badge |
| description | TEXT | Description |
| icon | VARCHAR(100) | Icone/emoji |
| criteria_type | VARCHAR(50) | Type : level_complete, stars_count, perfect_score, streak |
| criteria_value | INT | Valeur seuil |

### child_badges
Attribution des badges aux enfants (N:N).

| Colonne | Type | Description |
|---------|------|-------------|
| id | INT AUTO_INCREMENT | Cle primaire |
| child_id | INT | FK → children.id (ON DELETE CASCADE) |
| badge_id | INT | FK → badges.id |
| earned_at | DATETIME | Date d'obtention |
| UNIQUE | (child_id, badge_id) | Un badge par enfant max |

### child_level_progress
Progression de chaque enfant dans chaque niveau.

| Colonne | Type | Description |
|---------|------|-------------|
| id | INT AUTO_INCREMENT | Cle primaire |
| child_id | INT | FK → children.id (ON DELETE CASCADE) |
| level_id | INT | FK → levels.id |
| is_unlocked | TINYINT(1) DEFAULT 0 | Niveau deverrouille |
| best_score | INT DEFAULT 0 | Meilleur score |
| attempts_count | INT DEFAULT 0 | Nombre de tentatives |
| completed_at | DATETIME NULL | Premiere completion |
| UNIQUE | (child_id, level_id) | Un enregistrement par couple |

## Relations (diagramme ER simplifie)

```
users (1) ──── (N) children
children (1) ──── (N) game_sessions
children (1) ──── (N) child_level_progress
children (1) ──── (N) child_badges
children (1) ──── (N) exercise_attempts
levels (1) ──── (N) exercises
levels (1) ──── (N) game_sessions
levels (1) ──── (N) child_level_progress
badges (1) ──── (N) child_badges
game_sessions (1) ──── (N) exercise_attempts
```
