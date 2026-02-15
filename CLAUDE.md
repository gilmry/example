# MathKids - Instructions projet

## Projet
MathKids est un jeu interactif d'apprentissage des mathematiques pour enfants (4+ ans).
Specs completes : `docs/specs.txt` | WBS : `docs/WBS.md`

## Architecture
- **Backend** : PHP CodeIgniter 4 (MVC)
- **Frontend** : HTML5, CSS, Bootstrap 5.3 (avec parcimonie), jQuery 3.7+, jQuery UI 1.13+, Vanilla JS
- **DB** : MySQL (`mathkids_db`), charset utf8mb4
- **Serveur** : XAMPP (Apache + MySQL + PHP)
- **Chemin projet** : `c:\xampp\htdocs\mathkids_example`

## Conventions de code

### PHP (CodeIgniter 4)
- Controllers dans `app/Controllers/`, sous-dossiers `Parent/` et `Admin/`
- Models dans `app/Models/`
- Views dans `app/Views/`, organisees par module : `auth/`, `parent/`, `admin/`, `game/`, `layouts/`
- Filtres dans `app/Filters/` : AuthFilter, AdminFilter, ParentFilter
- Nommage : PascalCase pour classes, camelCase pour methodes
- Toujours utiliser les validation rules CI4 cote serveur
- Hasher les mots de passe avec `password_hash()` / `password_verify()`

### JavaScript
- Fichiers dans `public/js/`
- jQuery pour les interactions DOM, animations, AJAX
- jQuery UI uniquement pour le drag & drop (niveau 5)
- Vanilla JS quand jQuery ne convient pas
- DataTables pour les tableaux admin
- Toutes les reponses de jeu passent par AJAX (sans rechargement)

### CSS
- `public/css/mathkids.css` : theme principal
- Bootstrap utilise avec parcimonie (uniquement pour la mise en page)
- Police : Fredoka One (enfantin)
- Palette : bleu #4A90D9, vert #7ED321, orange #F5A623, rouge #D0021B, violet #9013FE

### Base de donnees
- 9 tables : users, children, levels, exercises, game_sessions, exercise_attempts, badges, child_badges, child_level_progress
- Migrations CI4 dans `app/Database/Migrations/`
- Seeders dans `app/Database/Seeds/`
- Toujours utiliser des FK avec contraintes

## Niveaux de jeu (dynamiques)
Les niveaux sont geres dynamiquement par l'admin (CRUD complet : creer, modifier, supprimer, activer/desactiver).
Chaque niveau contient des exercices de 3 types possibles :
- `multiple_choice` : choix multiples (boutons)
- `input` : saisie libre (champ numerique)
- `drag_drop` : glisser-deposer (jQuery UI)

Le seeder fournit 5 niveaux d'exemple, mais l'admin peut en creer autant qu'il veut.

## Roles
- **Parent** : inscription, gestion profils enfants, suivi progression
- **Admin** : gestion utilisateurs, CRUD niveaux, CRUD exercices, statistiques globales (DataTables)

## Documentation
- Dossier `docs/` miroir du projet : un fichier `.md` par fichier source
- Code abondamment commente (inline + fichier .md correspondant)
- Chaque fichier .md documente : chemin, but, dependances, methodes, exemples d'usage

## GitHub
- Repo : https://github.com/monarebeh-code/example
- Projet : https://github.com/users/monarebeh-code/projects/1
- 181 issues organisees en 11 phases (voir WBS)

## Cycle de travail obligatoire (a respecter pour CHAQUE issue)

1. **Implementer** le code correspondant a l'issue
2. **Commit** : un commit par issue, message referencant le numero d'issue (ex: `git commit -m "Closes #14 ..."`)
3. **CHANGELOG** : mettre a jour `docs/CHANGELOG.md` avec l'entree correspondante
4. **Fermer l'issue** : marquer l'issue GitHub comme fermee via `gh issue close <numero>`
5. **Push** : pousser vers origin

Ce cycle est **obligatoire** et ne doit jamais etre saute.

## Regles importantes
- Ne jamais utiliser Git Bash (cygpath casse) — utiliser les outils Claude Code ou PowerShell
- Utiliser `/c/xampp/php/php.exe` pour les commandes PHP (pas le PHP de Scoop)
- AJAX pour : verification email inscription, verification reponses jeu, chargement exercice suivant, toggles admin
- Sons dans `public/sounds/` : victory.mp3, encouragement.mp3, wrong.mp3, star_collect.mp3, click.mp3
- Images dans `public/images/`, uploads dans `public/uploads/`
- Protection CSRF sur tous les POST
- Filtres de securite par role sur chaque groupe de routes
