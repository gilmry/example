# Documentation des vues - MathKids

## Layouts (`app/Views/layouts/`)

### main.php
Layout principal pour les pages parent et admin.
- Navbar avec navigation contextuelle (parent ou admin selon role)
- CDN : Bootstrap 5.3 CSS/JS, jQuery 3.7, jQuery UI 1.13, DataTables
- Variables JS globales : `baseUrl`, `csrfName`, `csrfHash`
- Zone `content` (section CI4)
- Footer avec copyright

### auth.php
Layout pour les pages d'authentification (register, login, reset).
- Design centre, sans navbar
- Inclut Bootstrap et jQuery (pas jQuery UI/DataTables)
- Variables JS globales pour CSRF
- Logo MathKids en haut

### game.php
Layout pour l'interface de jeu.
- Plein ecran, sans navbar
- Inclut Bootstrap, jQuery, jQuery UI, game-engine.js, drag-drop.js
- Precharge les sons
- Bouton retour discret

## Vues Auth (`app/Views/auth/`)

| Fichier | Description |
|---------|-------------|
| `register.php` | Formulaire inscription (nom, email, mdp, confirmation) |
| `login.php` | Formulaire connexion (email, mdp) + lien inscription/oublie |
| `forgot_password.php` | Formulaire email pour reinitialisation |
| `reset_password.php` | Formulaire nouveau mdp (token en hidden) |

## Vues Parent (`app/Views/parent/`)

| Fichier | Description |
|---------|-------------|
| `dashboard.php` | Cards enfants avec stats rapides, taux reussite |
| `children/index.php` | Grille cards enfants avec avatar, etoiles, boutons actions |
| `children/create.php` | Formulaire creation (nom, age, avatar upload) |
| `children/edit.php` | Formulaire edition avec avatar actuel |
| `children/profile.php` | Profil detaille : progression, badges, sessions recentes |
| `progression/index.php` | Vue d'ensemble : stats globales + barres par niveau |
| `progression/level_detail.php` | Historique sessions pour un niveau |
| `progression/history.php` | Historique complet des sessions |
| `progression/badges.php` | Collection badges (gagnes/verrouilles) |

## Vues Admin (`app/Views/admin/`)

| Fichier | Description |
|---------|-------------|
| `dashboard.php` | Stats globales, users recents, sessions recentes, liens rapides |
| `users/index.php` | DataTables server-side, toggle actif, suppression inline |
| `users/view.php` | Detail utilisateur + liste enfants |
| `levels/index.php` | Cards niveaux avec stats, toggle enabled |
| `levels/edit.php` | Formulaire edition niveau |
| `exercises/index.php` | DataTables avec filtre niveau, toggle actif, suppression AJAX |
| `exercises/create.php` | Formulaire creation (champs dynamiques selon type) |
| `exercises/edit.php` | Formulaire edition exercice |
| `stats/index.php` | Tableau taux reussite par niveau, top 10 enfants, export CSV |
| `stats/level_detail.php` | Exercices les plus difficiles, sessions recentes |

## Vues Game (`app/Views/game/`)

| Fichier | Description |
|---------|-------------|
| `level_select.php` | Cards niveaux colores, verrouille/deverrouille, barres progression |
| `play.php` | Interface de jeu : barre progression, zone question, MCQ/input/drag, feedback |
| `results.php` | Ecran resultats : score, etoiles, detail tentatives, boutons rejouer/continuer |
