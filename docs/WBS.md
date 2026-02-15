# WBS – MathKids : Work Breakdown Structure

> Référence specs : [specs.txt](specs.txt)

---

## 1. Gestion de projet

| ID | Tâche | Livrable |
|----|-------|----------|
| 1.1 | Analyse des specs et rédaction du WBS | `docs/WBS.md` |
| 1.2 | Définition de l'architecture MVC (CodeIgniter 4) | Schéma architecture |
| 1.3 | Mise en place du versioning Git | Repo initialisé |

---

## 2. Environnement et infrastructure

| ID | Tâche | Livrable |
|----|-------|----------|
| 2.1 | Installation CodeIgniter 4 via Composer | Arborescence CI4 |
| 2.2 | Configuration `.env` (DB, baseURL, environment) | `.env` |
| 2.3 | Configuration `app/Config/App.php` (baseURL, session, CSRF) | `App.php` |
| 2.4 | Configuration `app/Config/Database.php` | Connexion MySQL |
| 2.5 | Création de la base de données `mathkids_db` (utf8mb4) | DB créée |
| 2.6 | Intégration Bootstrap 5.3 CSS/JS | `public/css/`, `public/js/` |
| 2.7 | Intégration jQuery 3.7+ | `public/js/jquery.min.js` |
| 2.8 | Intégration jQuery UI 1.13+ (drag & drop) | `public/js/jquery-ui.min.js` |
| 2.9 | Intégration DataTables jQuery plugin | `public/js/datatables.min.js` |
| 2.10 | Création arborescence dossiers assets | `public/css/`, `js/`, `sounds/`, `images/`, `uploads/` |

---

## 3. Base de données

### 3.1 Migrations

| ID | Table | Colonnes clés | Contraintes |
|----|-------|--------------|-------------|
| 3.1.1 | `users` | id, email, password, role (parent/admin), first_name, last_name, is_active, reset_token, reset_token_expires, created_at, updated_at | email UNIQUE |
| 3.1.2 | `children` | id, parent_id, name, age, avatar, total_stars, created_at, updated_at | parent_id FK → users.id |
| 3.1.3 | `levels` | id, name, description, difficulty (1-5), level_order, is_enabled, min_age, passing_score, badge_image, created_at, updated_at | level_order UNIQUE |
| 3.1.4 | `exercises` | id, level_id, question_text, question_type (multiple_choice/input/drag_drop), correct_answer, option_a, option_b, option_c, option_d, image, drag_data (JSON), points, time_limit, is_active, created_at, updated_at | level_id FK → levels.id |
| 3.1.5 | `game_sessions` | id, child_id, level_id, started_at, completed_at, total_score, total_questions, correct_answers, duration_seconds | child_id FK → children.id, level_id FK → levels.id |
| 3.1.6 | `exercise_attempts` | id, session_id, exercise_id, child_id, answer_given, is_correct, time_spent, stars_earned, attempted_at | session_id FK, exercise_id FK, child_id FK |
| 3.1.7 | `badges` | id, name, description, image, criteria_type (level_complete/stars_count/perfect_score/streak), criteria_value, created_at | — |
| 3.1.8 | `child_badges` | id, child_id, badge_id, earned_at | child_id FK, badge_id FK, UNIQUE(child_id, badge_id) |
| 3.1.9 | `child_level_progress` | id, child_id, level_id, best_score, attempts_count, is_unlocked, is_completed, first_completed_at, updated_at | child_id FK, level_id FK, UNIQUE(child_id, level_id) |

### 3.2 Exécution et seed

| ID | Tâche | Livrable |
|----|-------|----------|
| 3.2.1 | Exécuter les 9 migrations (`php spark migrate`) | Tables créées |
| 3.2.2 | Seeder : 1 admin (admin@mathkids.com) | Données admin |
| 3.2.3 | Seeder : 2 parents + 4 enfants (2 par parent) | Données parents/enfants |
| 3.2.4 | Seeder : 5 niveaux de jeu (voir section 8) | Données niveaux |
| 3.2.5 | Seeder : 10-15 exercices par niveau (50-75 total) | Données exercices |
| 3.2.6 | Seeder : définitions des badges | Données badges |
| 3.2.7 | Seeder : sessions de jeu de démo | Données démo |

---

## 4. Système d'authentification

### 4.1 Backend

| ID | Tâche | Fichier |
|----|-------|---------|
| 4.1.1 | Model `UserModel` : validation, findByEmail(), findByResetToken() | `app/Models/UserModel.php` |
| 4.1.2 | Filtre `AuthFilter` : vérifie session user_id | `app/Filters/AuthFilter.php` |
| 4.1.3 | Filtre `AdminFilter` : vérifie role === 'admin' | `app/Filters/AdminFilter.php` |
| 4.1.4 | Filtre `ParentFilter` : vérifie role === 'parent' | `app/Filters/ParentFilter.php` |
| 4.1.5 | Enregistrement des filtres | `app/Config/Filters.php` |
| 4.1.6 | Controller `Auth::register()` : inscription POST + validation + password_hash() | `app/Controllers/Auth.php` |
| 4.1.7 | Controller `Auth::checkEmail()` : vérification unicité email AJAX → JSON | `app/Controllers/Auth.php` |
| 4.1.8 | Controller `Auth::login()` : connexion POST + password_verify() + session | `app/Controllers/Auth.php` |
| 4.1.9 | Controller `Auth::logout()` : destruction session | `app/Controllers/Auth.php` |
| 4.1.10 | Controller `Auth::forgotPassword()` : génération token + envoi email | `app/Controllers/Auth.php` |
| 4.1.11 | Controller `Auth::resetPassword()` : validation token + mise à jour password | `app/Controllers/Auth.php` |

### 4.2 Frontend

| ID | Tâche | Fichier |
|----|-------|---------|
| 4.2.1 | Vue formulaire inscription | `app/Views/auth/register.php` |
| 4.2.2 | Vue formulaire connexion | `app/Views/auth/login.php` |
| 4.2.3 | Vue mot de passe oublié | `app/Views/auth/forgot_password.php` |
| 4.2.4 | Vue réinitialisation mot de passe | `app/Views/auth/reset_password.php` |
| 4.2.5 | JS : vérification unicité email au blur (AJAX) | `public/js/auth.js` |

---

## 5. Layouts et thème visuel

| ID | Tâche | Fichier |
|----|-------|---------|
| 5.1 | Layout principal (navbar rôle-based, footer, sections) | `app/Views/layouts/main.php` |
| 5.2 | Layout authentification (centré, minimaliste) | `app/Views/layouts/auth.php` |
| 5.3 | Layout jeu (plein écran, header enfant + étoiles) | `app/Views/layouts/game.php` |
| 5.4 | Thème CSS enfantin : palette colorée, police Fredoka One, boutons arrondis, cards | `public/css/mathkids.css` |
| 5.5 | Personnalisation Bootstrap responsive | Intégré dans `mathkids.css` |

---

## 6. Module Parent

### 6.1 Gestion des enfants

| ID | Tâche | Fichier |
|----|-------|---------|
| 6.1.1 | Model `ChildModel` : CRUD, getByParent(), updateStars() | `app/Models/ChildModel.php` |
| 6.1.2 | Controller `Parent\Children::index()` : liste des enfants | `app/Controllers/Parent/Children.php` |
| 6.1.3 | Controller `Parent\Children::create()` : formulaire + upload avatar | `app/Controllers/Parent/Children.php` |
| 6.1.4 | Controller `Parent\Children::edit()` : modification profil | `app/Controllers/Parent/Children.php` |
| 6.1.5 | Controller `Parent\Children::delete()` : suppression profil | `app/Controllers/Parent/Children.php` |
| 6.1.6 | Controller `Parent\Children::profile()` : profil détaillé + stats | `app/Controllers/Parent/Children.php` |
| 6.1.7 | Vue liste enfants (cards) | `app/Views/parent/children/index.php` |
| 6.1.8 | Vue création enfant (formulaire + upload) | `app/Views/parent/children/create.php` |
| 6.1.9 | Vue édition enfant | `app/Views/parent/children/edit.php` |
| 6.1.10 | Vue profil enfant détaillé | `app/Views/parent/children/profile.php` |

### 6.2 Dashboard et progression

| ID | Tâche | Fichier |
|----|-------|---------|
| 6.2.1 | Controller `Parent\Dashboard::index()` : tableau de bord, liste enfants, stats rapides | `app/Controllers/Parent/Dashboard.php` |
| 6.2.2 | Vue dashboard parent | `app/Views/parent/dashboard.php` |
| 6.2.3 | Model `ChildLevelProgressModel` : getProgressForChild(), unlockNextLevel() | `app/Models/ChildLevelProgressModel.php` |
| 6.2.4 | Model `ChildBadgeModel` : getBadgesForChild(), awardBadge() | `app/Models/ChildBadgeModel.php` |
| 6.2.5 | Model `BadgeModel` : getAll(), checkAndAward() | `app/Models/BadgeModel.php` |
| 6.2.6 | Controller `Parent\Progression::index()` : vue d'ensemble par enfant | `app/Controllers/Parent/Progression.php` |
| 6.2.7 | Controller `Parent\Progression::levelDetail()` : détail par niveau | `app/Controllers/Parent/Progression.php` |
| 6.2.8 | Controller `Parent\Progression::history()` : historique des scores | `app/Controllers/Parent/Progression.php` |
| 6.2.9 | Controller `Parent\Progression::badges()` : collection badges | `app/Controllers/Parent/Progression.php` |
| 6.2.10 | Vue progression overview | `app/Views/parent/progression/index.php` |
| 6.2.11 | Vue détail niveau | `app/Views/parent/progression/level_detail.php` |
| 6.2.12 | Vue historique scores | `app/Views/parent/progression/history.php` |
| 6.2.13 | Vue collection badges | `app/Views/parent/progression/badges.php` |
| 6.2.14 | JS : graphiques de progression | `public/js/parent-dashboard.js` |

---

## 7. Module Admin

### 7.1 Gestion des utilisateurs

| ID | Tâche | Fichier |
|----|-------|---------|
| 7.1.1 | Controller `Admin\Dashboard::index()` : stats globales | `app/Controllers/Admin/Dashboard.php` |
| 7.1.2 | Vue dashboard admin | `app/Views/admin/dashboard.php` |
| 7.1.3 | Controller `Admin\Users::index()` : liste DataTables | `app/Controllers/Admin/Users.php` |
| 7.1.4 | Controller `Admin\Users::ajaxList()` : JSON server-side DataTables | `app/Controllers/Admin/Users.php` |
| 7.1.5 | Controller `Admin\Users::view()` : détail utilisateur | `app/Controllers/Admin/Users.php` |
| 7.1.6 | Controller `Admin\Users::toggleActive()` : activer/désactiver (AJAX) | `app/Controllers/Admin/Users.php` |
| 7.1.7 | Controller `Admin\Users::delete()` : suppression | `app/Controllers/Admin/Users.php` |
| 7.1.8 | Vue liste utilisateurs (DataTables) | `app/Views/admin/users/index.php` |
| 7.1.9 | Vue détail utilisateur | `app/Views/admin/users/view.php` |

### 7.2 Gestion des niveaux (CRUD complet)

| ID | Tâche | Fichier |
|----|-------|---------|
| 7.2.1 | Model `LevelModel` : getEnabledLevels(), getAllWithStats(), getNextOrder() | `app/Models/LevelModel.php` |
| 7.2.2 | Controller `Admin\Levels::index()` : liste niveaux avec stats | `app/Controllers/Admin/Levels.php` |
| 7.2.3 | Controller `Admin\Levels::create()` : création niveau (formulaire + validation) | `app/Controllers/Admin/Levels.php` |
| 7.2.4 | Controller `Admin\Levels::edit()` : modification niveau | `app/Controllers/Admin/Levels.php` |
| 7.2.5 | Controller `Admin\Levels::delete()` : suppression niveau (AJAX, avec vérification intégrité) | `app/Controllers/Admin/Levels.php` |
| 7.2.6 | Controller `Admin\Levels::toggleEnabled()` : activer/désactiver (AJAX) | `app/Controllers/Admin/Levels.php` |
| 7.2.7 | Vue liste niveaux (bouton créer + supprimer + toggle) | `app/Views/admin/levels/index.php` |
| 7.2.8 | Vue création niveau | `app/Views/admin/levels/create.php` |
| 7.2.9 | Vue édition niveau | `app/Views/admin/levels/edit.php` |

### 7.3 Gestion des exercices

| ID | Tâche | Fichier |
|----|-------|---------|
| 7.3.1 | Model `ExerciseModel` : getByLevel(), getActiveByLevel(), getRandomForLevel() | `app/Models/ExerciseModel.php` |
| 7.3.2 | Controller `Admin\Exercises::index()` : liste DataTables par niveau | `app/Controllers/Admin/Exercises.php` |
| 7.3.3 | Controller `Admin\Exercises::ajaxList()` : JSON server-side | `app/Controllers/Admin/Exercises.php` |
| 7.3.4 | Controller `Admin\Exercises::create()` : création (upload image + JSON drag_data) | `app/Controllers/Admin/Exercises.php` |
| 7.3.5 | Controller `Admin\Exercises::edit()` : modification | `app/Controllers/Admin/Exercises.php` |
| 7.3.6 | Controller `Admin\Exercises::delete()` : suppression (AJAX) | `app/Controllers/Admin/Exercises.php` |
| 7.3.7 | Controller `Admin\Exercises::toggleActive()` : activer/désactiver (AJAX) | `app/Controllers/Admin/Exercises.php` |
| 7.3.8 | Vue liste exercices (DataTables) | `app/Views/admin/exercises/index.php` |
| 7.3.9 | Vue création exercice | `app/Views/admin/exercises/create.php` |
| 7.3.10 | Vue édition exercice | `app/Views/admin/exercises/edit.php` |

### 7.4 Statistiques

| ID | Tâche | Fichier |
|----|-------|---------|
| 7.4.1 | Controller `Admin\Stats::index()` : stats globales | `app/Controllers/Admin/Stats.php` |
| 7.4.2 | Controller `Admin\Stats::ajaxGlobalStats()` : JSON stats (AJAX) | `app/Controllers/Admin/Stats.php` |
| 7.4.3 | Controller `Admin\Stats::levelStats()` : stats par niveau | `app/Controllers/Admin/Stats.php` |
| 7.4.4 | Controller `Admin\Stats::exportCsv()` : export CSV | `app/Controllers/Admin/Stats.php` |
| 7.4.5 | Vue stats globales | `app/Views/admin/stats/index.php` |
| 7.4.6 | Vue stats par niveau | `app/Views/admin/stats/level_detail.php` |
| 7.4.7 | JS : DataTables init + toggles AJAX | `public/js/admin-datatables.js` |

---

## 8. Moteur de jeu

### Niveaux dynamiques

Les niveaux sont entièrement gérés par l'admin via le CRUD (section 7.2). L'admin crée autant de niveaux qu'il souhaite, y assigne des exercices, et les active/désactive librement. Le moteur de jeu charge dynamiquement les exercices du niveau choisi.

**Types d'exercices supportés :**
- `multiple_choice` : choix multiples (boutons)
- `input` : saisie libre (champ numérique)
- `drag_drop` : glisser-déposer (jQuery UI)

**Niveaux d'exemple (seeder) :**
1. Reconnaissance des chiffres (multiple_choice)
2. Comptage d'objets (multiple_choice, input)
3. Comparaison de quantités (multiple_choice)
4. Additions simples (input, multiple_choice)
5. Tri de formes géométriques (drag_drop)

### 8.1 Backend jeu

| ID | Tâche | Fichier |
|----|-------|---------|
| 8.1.1 | Model `GameSessionModel` : create, getSessionsByChild(), getGlobalStats(), getSuccessRateByLevel() | `app/Models/GameSessionModel.php` |
| 8.1.2 | Model `ExerciseAttemptModel` : create, getAttemptsBySession() | `app/Models/ExerciseAttemptModel.php` |
| 8.1.3 | Controller `Game::index()` : sélection niveau (verrouillé/déverrouillé) | `app/Controllers/Game.php` |
| 8.1.4 | Controller `Game::play($levelId)` : créer session, charger interface jeu | `app/Controllers/Game.php` |
| 8.1.5 | Controller `Game::nextExercise()` : AJAX POST → JSON exercice suivant | `app/Controllers/Game.php` |
| 8.1.6 | Controller `Game::checkAnswer()` : AJAX POST → vérification, enregistrement tentative, JSON feedback | `app/Controllers/Game.php` |
| 8.1.7 | Controller `Game::completeSession()` : AJAX POST → score final, badges, déverrouillage niveau suivant | `app/Controllers/Game.php` |
| 8.1.8 | Controller `Game::results($sessionId)` : écran résultats | `app/Controllers/Game.php` |

### 8.2 Frontend jeu

| ID | Tâche | Fichier |
|----|-------|---------|
| 8.2.1 | Vue sélection de niveau (cards verrouillées/déverrouillées) | `app/Views/game/level_select.php` |
| 8.2.2 | Vue interface de jeu (zone exercice, compteur étoiles, barre progression) | `app/Views/game/play.php` |
| 8.2.3 | Vue résultats (étoiles gagnées, badges débloqués, bouton rejouer/continuer) | `app/Views/game/results.php` |
| 8.2.4 | JS GameEngine : loadExercise() – rendu par type (multiple_choice, input, drag_drop) | `public/js/game-engine.js` |
| 8.2.5 | JS GameEngine : submitAnswer() – AJAX vers checkAnswer | `public/js/game-engine.js` |
| 8.2.6 | JS GameEngine : showFeedback() – animation correcte (bounce vert) / incorrecte (shake rouge) | `public/js/game-engine.js` |
| 8.2.7 | JS GameEngine : loadNext() – AJAX vers nextExercise | `public/js/game-engine.js` |
| 8.2.8 | JS GameEngine : completeGame() – AJAX vers completeSession | `public/js/game-engine.js` |
| 8.2.9 | JS SoundManager : preload et play (victory, encouragement, wrong, star_collect, click) | `public/js/game-engine.js` |
| 8.2.10 | JS Drag & Drop : jQuery UI Draggable/Droppable pour niveau 5 | `public/js/drag-drop.js` |
| 8.2.11 | Animations jQuery : étoile volante vers compteur, glow correct, shake erreur | `public/js/game-engine.js` |
| 8.2.12 | Fichiers sons : victory.mp3, encouragement.mp3, wrong.mp3, star_collect.mp3, click.mp3 | `public/sounds/` |

### 8.3 Logique métier jeu

| ID | Tâche | Description |
|----|-------|-------------|
| 8.3.1 | Système d'étoiles | Chaque bonne réponse = points (configurable par exercice). Cumul dans children.total_stars |
| 8.3.2 | Système de badges | Badges attribués selon critères : level_complete, stars_count, perfect_score, streak |
| 8.3.3 | Déverrouillage niveaux | Niveau 1 toujours ouvert. Niveaux suivants déverrouillés quand passing_score atteint au niveau précédent |
| 8.3.4 | Flux AJAX réponse | Soumission → checkAnswer → feedback visuel+sonore (1.5s) → nextExercise → rendu |
| 8.3.5 | Flux AJAX drag & drop | Placement items → validation matching → submitAnswer → feedback |

---

## 9. Routage

| ID | Groupe | Filtre | Routes clés |
|----|--------|--------|-------------|
| 9.1 | `auth/*` | Aucun (public) | register, login, logout, check-email, forgot-password, reset-password |
| 9.2 | `parent/*` | auth + parent | dashboard, children (CRUD), select-child, progression |
| 9.3 | `game/*` | auth + parent | index, play, next-exercise, check-answer, complete-session, results |
| 9.4 | `admin/*` | auth + admin | dashboard, users (list/view/toggle/delete), levels (list/edit/toggle), exercises (CRUD), stats |

---

## 10. Documentation (dossier miroir docs/)

| ID | Tâche | Fichier |
|----|-------|---------|
| 10.1 | Vue d'ensemble projet, installation, architecture | `docs/README.md` |
| 10.2 | Schéma base de données complet + diagramme ER | `docs/database/schema.md` |
| 10.3 | Documentation des migrations | `docs/database/migrations.md` |
| 10.4 | Documentation config App | `docs/config/App.md` |
| 10.5 | Documentation routes | `docs/config/Routes.md` |
| 10.6 | Documentation filtres | `docs/config/Filters.md` |
| 10.7 | Documentation controller Auth (méthodes, params, retours) | `docs/controllers/Auth.md` |
| 10.8 | Documentation controller Game | `docs/controllers/Game.md` |
| 10.9 | Documentation controllers Parent (Dashboard, Children, Progression) | `docs/controllers/Parent_Dashboard.md`, `Parent_Children.md`, `Parent_Progression.md` |
| 10.10 | Documentation controllers Admin (Dashboard, Users, Levels, Exercises, Stats) | `docs/controllers/Admin_*.md` |
| 10.11 | Documentation de chaque Model (un .md par model) | `docs/models/*.md` |
| 10.12 | Documentation des vues par groupe | `docs/views/auth.md`, `parent.md`, `admin.md`, `game.md`, `layouts.md` |
| 10.13 | Documentation des filtres | `docs/filters/AuthFilter.md`, `AdminFilter.md`, `ParentFilter.md` |
| 10.14 | Documentation CSS | `docs/public/css.md` |
| 10.15 | Documentation JS game-engine | `docs/public/js_game_engine.md` |
| 10.16 | Documentation JS drag-drop | `docs/public/js_drag_drop.md` |
| 10.17 | Documentation JS admin | `docs/public/js_admin.md` |
| 10.18 | Documentation JS parent | `docs/public/js_parent.md` |
| 10.19 | Documentation sons et images | `docs/public/sounds.md`, `docs/public/images.md` |
| 10.20 | Commentaires inline abondants dans chaque fichier source | Tous les fichiers PHP, JS, CSS |

---

## 11. Tests et finalisation

| ID | Tâche | Type |
|----|-------|------|
| 11.1 | Test inscription + détection doublon email (AJAX) | Fonctionnel |
| 11.2 | Test login/logout parent et admin | Fonctionnel |
| 11.3 | Test reset password (token + email) | Fonctionnel |
| 11.4 | Test CRUD profils enfants + upload avatar | Fonctionnel |
| 11.5 | Test session de jeu complète – Niveau 1 : reconnaissance chiffres | Fonctionnel |
| 11.6 | Test session de jeu complète – Niveau 2 : comptage objets | Fonctionnel |
| 11.7 | Test session de jeu complète – Niveau 3 : comparaison quantités | Fonctionnel |
| 11.8 | Test session de jeu complète – Niveau 4 : additions simples | Fonctionnel |
| 11.9 | Test session de jeu complète – Niveau 5 : tri formes drag & drop | Fonctionnel |
| 11.10 | Test vérification réponses temps réel (AJAX sans rechargement) | Fonctionnel |
| 11.11 | Test chargement dynamique exercice suivant (AJAX) | Fonctionnel |
| 11.12 | Test comptage étoiles et attribution badges | Fonctionnel |
| 11.13 | Test déverrouillage niveaux progressif | Fonctionnel |
| 11.14 | Test DataTables admin (search, sort, pagination) | Fonctionnel |
| 11.15 | Test CRUD exercices admin + upload image | Fonctionnel |
| 11.16 | Test toggle niveaux enable/disable | Fonctionnel |
| 11.17 | Test statistiques globales et par niveau | Fonctionnel |
| 11.18 | Test responsive mobile/tablette | UI |
| 11.19 | Test sons cross-browser | UI |
| 11.20 | Test sécurité : filtres de rôles (parent ne peut pas accéder admin et vice versa) | Sécurité |
| 11.21 | Test sécurité : protection CSRF sur tous les formulaires POST | Sécurité |
| 11.22 | Polish : spinners de chargement AJAX | UI |
| 11.23 | Polish : toasts notifications succès/erreur | UI |
| 11.24 | Polish : validation upload images (max 2MB, types image uniquement) | Sécurité |
| 11.25 | Polish : pages 404 et erreur stylisées MathKids | UI |
| 11.26 | Polish : permissions dossiers writable/ et uploads/ | Infrastructure |

---

## Résumé quantitatif

| Élément | Quantité |
|---------|----------|
| Tables MySQL | 9 |
| Migrations | 9 |
| Models | 9 (User, Child, Level, Exercise, GameSession, ExerciseAttempt, Badge, ChildBadge, ChildLevelProgress) |
| Controllers | 10 (Auth, Game, Parent\Dashboard, Parent\Children, Parent\Progression, Admin\Dashboard, Admin\Users, Admin\Levels, Admin\Exercises, Admin\Stats) |
| Filtres | 3 (Auth, Admin, Parent) |
| Layouts | 3 (main, auth, game) |
| Groupes de vues | ~25 fichiers PHP |
| Fichiers JS | 5 (auth, game-engine, drag-drop, admin-datatables, parent-dashboard) |
| Fichiers CSS | 1 principal (mathkids.css) |
| Fichiers sons | 5 (victory, encouragement, wrong, star_collect, click) |
| Fichiers docs/ | ~30 fichiers .md |
| **Total estimé de fichiers** | **~100 fichiers** |
