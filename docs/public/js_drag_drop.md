# JavaScript Drag & Drop - MathKids

## Fichier
`public/js/drag-drop.js`

## Description
Gere le drag & drop pour le niveau 5 (tri de formes geometriques) via jQuery UI.

## Fonction initDragDrop()

Appelee par `GameEngine.renderDragDrop()` apres le rendu HTML des items et zones.

### Logique

1. **Items draggables** (`#dragItems .drag-item`) :
   - `revert: 'invalid'` : retour a la position si pas depose dans une zone valide
   - `cursor: 'grabbing'`, `zIndex: 1000`, `opacity: 0.8`
   - Animation scale 1.1 au debut du drag
   - Son `click` au debut du drag

2. **Zones droppables** (`#dropTargets .drop-target`) :
   - `accept: '.drag-item'`, `tolerance: 'pointer'`
   - Classe `ui-droppable-hover` au survol
   - **Drop correct** (data-zone match) : fixe l'item dans la zone, desactive le drag, classe `correct-glow`, son `star_collect`
   - **Drop incorrect** : animation `wrong-shake` (500ms), son `wrong`

3. **Completion** : quand tous les items sont places correctement, affiche le bouton `#btnValidateDrag`
