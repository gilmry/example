# JavaScript Admin - MathKids

## Fichier
`public/js/admin-datatables.js`

## Description
Scripts communs pour les pages admin : DataTables, toggles AJAX, confirmations suppression.

## Fonctionnalites

### DataTables Defaults
Configuration par defaut pour toutes les DataTables admin :
- Langue francaise (CDN i18n fr-FR.json)
- 25 lignes par page
- Responsive active

### Toggle generique (`.ajax-toggle`)
Handler pour les switches on/off AJAX :
- Lit l'URL depuis `data-url`
- POST avec token CSRF
- Revert le switch en cas d'erreur

### Suppression generique (`.ajax-delete`)
Handler pour les boutons de suppression AJAX :
- Confirmation `confirm()` avec nom de l'element (`data-name`)
- POST avec token CSRF
- Recharge le DataTable le plus proche ou la page

### Confirmation formulaire (`.confirm-delete`)
Confirmation avant soumission de formulaires POST de suppression.
