# Configuration Routes - MathKids

## Fichier

`app/Config/Routes.php`

## Groupes de routes

### Routes publiques - Auth (`/auth/*`)
Aucun filtre applique. Accessibles sans connexion.

| Methode | Route | Controller | Description |
|---------|-------|-----------|-------------|
| GET/POST | `/auth/register` | `Auth::register` | Inscription |
| GET/POST | `/auth/login` | `Auth::login` | Connexion |
| POST | `/auth/check-email` | `Auth::checkEmail` | Verification email AJAX |
| GET/POST | `/auth/forgot-password` | `Auth::forgotPassword` | Mot de passe oublie |
| GET/POST | `/auth/reset-password/(:any)` | `Auth::resetPassword` | Reinitialisation mdp |
| GET | `/auth/logout` | `Auth::logout` | Deconnexion |

### Routes Parent (`/parent/*`)
Filtres : `auth` + `parent`

| Methode | Route | Controller | Description |
|---------|-------|-----------|-------------|
| GET | `/parent/dashboard` | `Parent\Dashboard::index` | Tableau de bord |
| GET | `/parent/children` | `Parent\Children::index` | Liste enfants |
| GET/POST | `/parent/children/create` | `Parent\Children::create` | Creer enfant |
| GET/POST | `/parent/children/edit/(:num)` | `Parent\Children::edit` | Modifier enfant |
| POST | `/parent/children/delete/(:num)` | `Parent\Children::delete` | Supprimer enfant |
| GET | `/parent/children/profile/(:num)` | `Parent\Children::profile` | Profil detaille |
| GET | `/parent/progression/(:num)` | `Parent\Progression::index` | Vue progression |
| GET | `/parent/progression/(:num)/level/(:num)` | `Parent\Progression::levelDetail` | Detail niveau |
| GET | `/parent/progression/(:num)/history` | `Parent\Progression::history` | Historique |
| GET | `/parent/progression/(:num)/badges` | `Parent\Progression::badges` | Badges |

### Routes Jeu (`/game/*`)
Filtres : `auth` + `parent`

| Methode | Route | Controller | Description |
|---------|-------|-----------|-------------|
| GET | `/game/` | `Game::index` | Selection niveau |
| GET | `/game/play/(:num)` | `Game::play` | Lancer une partie |
| POST | `/game/next-exercise` | `Game::nextExercise` | Exercice suivant (AJAX) |
| POST | `/game/check-answer` | `Game::checkAnswer` | Verifier reponse (AJAX) |
| POST | `/game/complete-session` | `Game::completeSession` | Terminer session (AJAX) |
| GET | `/game/results/(:num)` | `Game::results` | Ecran resultats |

### Routes Admin (`/admin/*`)
Filtres : `auth` + `admin`

| Methode | Route | Controller | Description |
|---------|-------|-----------|-------------|
| GET | `/admin/dashboard` | `Admin\Dashboard::index` | Tableau de bord |
| GET | `/admin/users` | `Admin\Users::index` | Liste utilisateurs |
| POST | `/admin/users/ajax-list` | `Admin\Users::ajaxList` | DataTables AJAX |
| GET | `/admin/users/view/(:num)` | `Admin\Users::view` | Detail utilisateur |
| POST | `/admin/users/toggle-active/(:num)` | `Admin\Users::toggleActive` | Toggle actif AJAX |
| POST | `/admin/users/delete/(:num)` | `Admin\Users::delete` | Supprimer utilisateur |
| GET | `/admin/levels` | `Admin\Levels::index` | Liste niveaux |
| GET/POST | `/admin/levels/edit/(:num)` | `Admin\Levels::edit` | Modifier niveau |
| POST | `/admin/levels/toggle-enabled/(:num)` | `Admin\Levels::toggleEnabled` | Toggle enabled AJAX |
| GET | `/admin/exercises` | `Admin\Exercises::index` | Liste exercices |
| POST | `/admin/exercises/ajax-list` | `Admin\Exercises::ajaxList` | DataTables AJAX |
| GET/POST | `/admin/exercises/create` | `Admin\Exercises::create` | Creer exercice |
| GET/POST | `/admin/exercises/edit/(:num)` | `Admin\Exercises::edit` | Modifier exercice |
| POST | `/admin/exercises/delete/(:num)` | `Admin\Exercises::delete` | Supprimer AJAX |
| POST | `/admin/exercises/toggle-active/(:num)` | `Admin\Exercises::toggleActive` | Toggle actif AJAX |
| GET | `/admin/stats` | `Admin\Stats::index` | Statistiques |
| GET | `/admin/stats/ajax-global` | `Admin\Stats::ajaxGlobalStats` | Stats globales AJAX |
| GET | `/admin/stats/level/(:num)` | `Admin\Stats::levelStats` | Stats par niveau |
| GET | `/admin/stats/export-csv` | `Admin\Stats::exportCsv` | Export CSV |
