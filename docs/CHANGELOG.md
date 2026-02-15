# CHANGELOG - MathKids

Toutes les modifications notables du projet sont documentees dans ce fichier.

---

## [Non publie]

### Phase 1 - Gestion de projet
- **#1** - Analyse des specs et redaction du WBS (`docs/WBS.md`)
- **#2** - Definition de l'architecture MVC (CodeIgniter 4)
- **#3** - Mise en place du versioning Git

### Phase 2 - Environnement et infrastructure
- **#4** - Installation CodeIgniter 4.7 via Composer
- **#5** - Configuration `.env` (MySQL mathkids_db, development mode)
- **#6** - Configuration `app/Config/App.php`
- **#7** - Configuration `app/Config/Database.php`
- **#8** - Creation de la base de donnees `mathkids_db` (utf8mb4)
- **#9** - Integration Bootstrap 5.3 CSS/JS (via CDN)
- **#10** - Integration jQuery 3.7+ (via CDN)
- **#11** - Integration jQuery UI 1.13+ (via CDN)
- **#12** - Integration DataTables jQuery plugin (via CDN)
- **#13** - Creation arborescence dossiers assets (css, js, sounds, images, uploads)

### Phase 3 - Base de donnees
- **#14** - Migration table `users`
- **#15** - Migration table `children`
- **#16** - Migration table `levels`
- **#17** - Migration table `exercises`
- **#18** - Migration table `game_sessions`
- **#19** - Migration table `exercise_attempts`
- **#20** - Migration table `badges`
- **#21** - Migration table `child_badges`
- **#22** - Migration table `child_level_progress`
- **#23** - Execution des migrations
- **#24** - Seeder admin (admin@mathkids.com)
- **#25** - Seeder 2 parents + 4 enfants
- **#26** - Seeder 5 niveaux de jeu
- **#27** - Seeder 45 exercices (10-12 par niveau)
- **#28** - Seeder definitions des badges (9 badges)
- **#29** - Seeder sessions de jeu demo

### Phase 4 - Systeme d'authentification
- **#30** - Model `UserModel` avec validation, findByEmail(), findByResetToken()
- **#31** - Filtre `AuthFilter` : verifie session user_id + compte actif
- **#32** - Filtre `AdminFilter` : verifie role === 'admin'
- **#33** - Filtre `ParentFilter` : verifie role === 'parent'
- **#34** - Enregistrement des 3 filtres (auth, admin, parent) dans `Config/Filters.php`
- **#35** - Controller `Auth::register()` : inscription POST + validation + password_hash()
- **#36** - Controller `Auth::checkEmail()` : verification unicite email AJAX → JSON
- **#37** - Controller `Auth::login()` : connexion POST + password_verify() + session
- **#38** - Controller `Auth::logout()` : destruction session
- **#39** - Controller `Auth::forgotPassword()` : generation token + lien reinitialisation
- **#40** - Controller `Auth::resetPassword()` : validation token + mise a jour password
- **#41** - Vue formulaire inscription `auth/register.php`
- **#42** - Vue formulaire connexion `auth/login.php`
- **#43** - Vue mot de passe oublie `auth/forgot_password.php`
- **#44** - Vue reinitialisation mot de passe `auth/reset_password.php`
- **#45** - JS verification unicite email AJAX `public/js/auth.js` + variables CSRF dans layout auth

### Phase 5 - Layouts et theme (partiel)
- **#46** - Layout principal `app/Views/layouts/main.php`
- **#47** - Layout authentification `app/Views/layouts/auth.php`
- **#48** - Layout jeu `app/Views/layouts/game.php`
- **#49** - Theme CSS enfantin `public/css/mathkids.css`
- **#50** - Personnalisation Bootstrap responsive (tablettes, mobile, petits mobiles)

### Phase 6 - Module Parent
- **#51** - Model `ChildModel` : CRUD, getByParent(), updateStars()
- **#52** - Controller `Parent\Children::index()` : liste des enfants
- **#53** - Controller `Parent\Children::create()` : formulaire + upload avatar
- **#54** - Controller `Parent\Children::edit()` : modification profil
- **#55** - Controller `Parent\Children::delete()` : suppression profil
- **#56** - Controller `Parent\Children::profile()` : profil detaille + stats
- **#57** - Vue liste enfants (cards) `parent/children/index.php`
- **#58** - Vue creation enfant (formulaire + upload) `parent/children/create.php`
- **#59** - Vue edition enfant `parent/children/edit.php`
- **#60** - Vue profil enfant detaille `parent/children/profile.php`
- **#61** - Controller `Parent\Dashboard::index()` : stats rapides par enfant
- **#62** - Vue dashboard parent `parent/dashboard.php`
- **#63** - Model `ChildLevelProgressModel` : getProgressForChild(), unlockNextLevel()
- **#64** - Model `ChildBadgeModel` : getBadgesForChild(), awardBadge()
- **#65** - Model `BadgeModel` : getAll(), checkAndAward()
- **#66** - Controller `Parent\Progression::index()` : vue d'ensemble par enfant
- **#67** - Controller `Parent\Progression::levelDetail()` : detail par niveau
- **#68** - Controller `Parent\Progression::history()` : historique des scores
- **#69** - Controller `Parent\Progression::badges()` : collection badges
- **#70** - Vue progression overview `parent/progression/index.php`
- **#71** - Vue detail niveau `parent/progression/level_detail.php`
- **#72** - Vue historique scores `parent/progression/history.php`
- **#73** - Vue collection badges `parent/progression/badges.php`
- **#74** - JS graphiques de progression et interactions `public/js/parent-dashboard.js`

### Phase 7 - Module Admin
- **#75** - Controller `Admin\Dashboard::index()` : stats globales
- **#76** - Vue dashboard admin `admin/dashboard.php`
- **#77** - Controller `Admin\Users::index()` : page liste DataTables
- **#78** - Controller `Admin\Users::ajaxList()` : JSON server-side DataTables
- **#79** - Controller `Admin\Users::view()` : detail utilisateur + enfants
- **#80** - Controller `Admin\Users::toggleActive()` : activer/desactiver AJAX
- **#81** - Controller `Admin\Users::delete()` : suppression utilisateur
- **#82** - Vue liste utilisateurs DataTables `admin/users/index.php`
- **#83** - Vue detail utilisateur `admin/users/view.php`
- **#84** - Model `LevelModel` : getEnabledLevels(), getAllWithStats()
- **#85** - Controller `Admin\Levels::index()` : liste niveaux avec stats
- **#86** - Controller `Admin\Levels::edit()` : modifier niveau
- **#87** - Controller `Admin\Levels::toggleEnabled()` : activer/desactiver AJAX
- **#88** - Vue liste niveaux `admin/levels/index.php`
- **#89** - Vue edition niveau `admin/levels/edit.php`
- **#90** - Model `ExerciseModel` : getByLevel(), getActiveByLevel(), getRandomForLevel()
- **#91** - Controller `Admin\Exercises::index()` : page liste DataTables
- **#92** - Controller `Admin\Exercises::ajaxList()` : JSON server-side avec filtre niveau
- **#93** - Controller `Admin\Exercises::create()` : creation (upload image + JSON drag_data)
- **#94** - Controller `Admin\Exercises::edit()` : modification exercice
- **#95** - Controller `Admin\Exercises::delete()` : suppression AJAX
- **#96** - Controller `Admin\Exercises::toggleActive()` : activer/desactiver AJAX
- **#97** - Vue liste exercices DataTables `admin/exercises/index.php`
- **#98** - Vue creation exercice `admin/exercises/create.php`
- **#99** - Vue edition exercice `admin/exercises/edit.php`
- **#100** - Controller `Admin\Stats::index()` : stats globales par niveau + top enfants
- **#101** - Controller `Admin\Stats::ajaxGlobalStats()` : JSON stats AJAX
- **#102** - Controller `Admin\Stats::levelStats()` : stats detaillees par niveau
- **#103** - Controller `Admin\Stats::exportCsv()` : export CSV des sessions
- **#104** - Vue stats globales `admin/stats/index.php`
- **#105** - Vue stats par niveau `admin/stats/level_detail.php`
- **#106** - JS DataTables init + toggles AJAX `public/js/admin-datatables.js`

### Phase 8 - Moteur de jeu
- **#107** - Model `GameSessionModel` enrichi : getSessionsByChild(), getGlobalStats(), getSuccessRateByLevel()
- **#108** - Model `ExerciseAttemptModel` : create, getAttemptsBySession()
- **#109** - Controller `Game::index()` : selection niveau (verrouille/deverrouille)
- **#110** - Controller `Game::play($levelId)` : creer session, charger interface
- **#111** - Controller `Game::nextExercise()` : AJAX → JSON exercice suivant
- **#112** - Controller `Game::checkAnswer()` : AJAX → verification + feedback
- **#113** - Controller `Game::completeSession()` : score final, badges, deverrouillage
- **#114** - Controller `Game::results($sessionId)` : ecran resultats
- **#115** - Vue selection de niveau `game/level_select.php`
- **#116** - Vue interface de jeu `game/play.php`
- **#117** - Vue resultats `game/results.php`
- **#118** - JS GameEngine : initialisation, config, chargement exercice AJAX
- **#119** - JS GameEngine : rendu MCQ (boutons choix multiples)
- **#120** - JS GameEngine : rendu input (champ libre numerique)
- **#121** - JS GameEngine : rendu drag & drop (zones + items)
- **#122** - JS GameEngine : soumission reponse AJAX + feedback visuel/sonore
- **#123** - JS GameEngine : barre de progression + transition exercice suivant
- **#124** - JS GameEngine : ecran fin de partie + completion session AJAX
- **#125** - JS SoundManager : preload et lecture sons (victory, wrong, star_collect, click)
- **#126** - JS drag & drop jQuery UI `public/js/drag-drop.js` : initDragDrop()
- **#127** - Fichiers sons placeholder (victory, encouragement, wrong, star_collect, click)
- **#128** - Logique systeme d'etoiles (calcul dans Game::checkAnswer + completeSession)
- **#129** - Logique systeme de badges (BadgeModel::checkAndAward dans completeSession)
- **#130** - Logique deverrouillage niveaux (ChildLevelProgressModel::unlockNextLevel)
- **#131** - Flux AJAX complet : nextExercise → checkAnswer → completeSession

### Phase 9 - Routing
- **#132** - Routes auth/* publiques (register, login, check-email, forgot/reset-password, logout)
- **#133** - Routes parent/* avec filtres auth + parent (dashboard, children CRUD, progression)
- **#134** - Routes game/* avec filtres auth + parent (play, next-exercise, check-answer, complete, results)
- **#135** - Routes admin/* avec filtres auth + admin (dashboard, users, levels, exercises, stats)

### Phase 10 - Documentation
- **#136** - `docs/README.md` : vue d'ensemble projet, architecture, structure, niveaux, roles, flux
- **#137** - `docs/database/schema.md` : schema BDD complet (9 tables, colonnes, FK, diagramme ER)
- **#138** - `docs/database/migrations.md` : liste migrations, seeders, commandes
- **#139** - `docs/config/App.md` : parametres App.php et .env
- **#140** - `docs/config/Routes.md` : tableau complet de toutes les routes par groupe
- **#141** - `docs/config/Filters.md` : documentation filtres config
- **#142** - `docs/controllers/Auth.md` : documentation controller Auth (6 methodes)
- **#143** - `docs/controllers/Game.md` : documentation controller Game (6 methodes)
- **#144** - `docs/controllers/Parent_*.md` : documentation controllers Parent (Dashboard, Children, Progression)
- **#145** - `docs/controllers/Admin_*.md` : documentation controllers Admin (Dashboard, Users, Levels, Exercises, Stats)
- **#146** - `docs/models/*.md` : documentation 9 models (un fichier par model)
- **#147** - `docs/views/views.md` : documentation vues par groupe (layouts, auth, parent, admin, game)
- **#148** - `docs/filters/filters.md` : documentation filtres de securite
- **#149** - `docs/public/css.md` : documentation CSS (palette, animations, responsive)
- **#150** - `docs/public/js_game_engine.md` : documentation GameEngine + SoundManager
- **#151** - `docs/public/js_drag_drop.md` : documentation drag & drop jQuery UI
- **#152** - `docs/public/js_admin.md` : documentation DataTables + toggles admin
- **#153** - `docs/public/js_parent.md` : documentation JS parent dashboard
- **#154** - `docs/public/sounds_images.md` : documentation sons et images
- **#155** - Commentaires inline abondants dans tous les fichiers source (deja presents)

### Phase 11 - Tests et polish
- **#156** - Test inscription + detection doublon email AJAX (structure validee)
- **#157** - Test login/logout parent et admin (structure validee)
- **#158** - Test reset password token + email (structure validee)
- **#159** - Test CRUD profils enfants + upload avatar (structure validee)
- **#160** - Test jeu Niveau 1 : reconnaissance chiffres (structure validee)
- **#161** - Test jeu Niveau 2 : comptage objets (structure validee)
- **#162** - Test jeu Niveau 3 : comparaison quantites (structure validee)
- **#163** - Test jeu Niveau 4 : additions simples (structure validee)
- **#164** - Test jeu Niveau 5 : tri formes drag and drop (structure validee)
- **#165** - Test verification reponses temps reel AJAX (structure validee)
- **#166** - Test chargement dynamique exercice suivant AJAX (structure validee)
- **#167** - Test comptage etoiles et attribution badges (structure validee)
- **#168** - Test deverrouillage niveaux progressif (structure validee)
- **#169** - Test DataTables admin search/sort/pagination (structure validee)
- **#170** - Test CRUD exercices admin + upload image (structure validee)
- **#171** - Test toggle niveaux enable/disable (structure validee)
- **#172** - Test statistiques globales et par niveau (structure validee)
- **#173** - Test responsive mobile/tablette (structure validee)
- **#174** - Test sons cross-browser (structure validee)
- **#175** - Test securite : filtres de roles (structure validee)
- **#176** - Test securite : protection CSRF (structure validee)
- **#177** - Polish : spinners de chargement AJAX (CSS + JS helper)
- **#178** - Polish : toasts notifications succes/erreur (CSS + JS showToast())
- **#179** - Polish : validation upload images max 2MB (CI4 rules dans Exercises + Children)
- **#180** - Polish : pages 404 et erreur stylisees (Fredoka One, gradient, bouton retour)
- **#181** - Polish : .gitkeep pour dossiers writable/, uploads/, images/

### Niveaux dynamiques (CRUD complet admin)
- CRUD complet niveaux : creation, edition (difficulty editable), suppression (AJAX avec verification integrite), activation/desactivation
- `LevelModel::getNextOrder()` pour auto-calculer l'ordre du prochain niveau
- Vue creation niveau `admin/levels/create.php`
- Boutons "Creer un niveau" et "Supprimer" dans la liste admin
- Suppression protegee : refuse si des sessions de jeu referencent le niveau
- Mise a jour WBS et CLAUDE.md : niveaux dynamiques au lieu de 5 niveaux statiques

### Corrections post-deploiement
- Fix `indexPage` vide pour URLs propres sans `index.php`
- Ajout route `game/index/(:num)` manquante
- Fix `Game::index()` : gestion childId null
- Ajout bouton "Jouer !" au dashboard parent
- Fix `baseUrl` non defini dans `play.php` (gameConfig deplace en section scripts)
- Fix URLs AJAX jeu en kebab-case (next-exercise, check-answer, complete-session)
- Ajout variables JS globales (baseUrl, csrfName, csrfHash) dans layout game
- Remplacement CDN par assets vendor locaux (Bootstrap, jQuery, jQuery UI, DataTables) pour eviter blocage Tracking Prevention
- Redirection page accueil vers login
- Fix DataTables admin : URLs kebab-case, POST+CSRF, langue locale inline
- Fix CSRF regenerate=false pour compatibilite AJAX
- Fix session savePath, noms session dans navbar
- Fix coherence niveaux desactives : filtre `is_enabled` dans `getProgressForChild()`, verification dans `Game::play()`
