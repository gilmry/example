# CSS Theme - MathKids

## Fichier
`public/css/mathkids.css`

## Description
Theme principal enfantin pour MathKids. Utilise Bootstrap 5.3 avec parcimonie.

## Police
**Fredoka One** (Google Fonts) - police arrondie enfantine

## Palette de couleurs

| Couleur | Code | Utilisation |
|---------|------|-------------|
| Bleu | `#4A90D9` | Couleur primaire, liens, boutons principaux |
| Vert | `#7ED321` | Succes, bonnes reponses, progression |
| Orange | `#F5A623` | Avertissements, etoiles |
| Rouge | `#D0021B` | Erreurs, mauvaises reponses |
| Violet | `#9013FE` | Accents, badges speciaux |

## Sections principales

### Cards personnalisees (`.card-mk`)
Cards arrondies avec ombre portee, utilisees dans tous les modules.

### Boutons (`.btn-mk-*`)
Boutons colores arrondis avec effets hover (scale + shadow).

### Etoiles (`.star-icon`)
Icones etoiles animees pour le systeme de recompenses.

### Barre de progression (`.progress-mk`)
Barres de progression colorees avec animations.

### Animations
- `.correct-glow` : lueur verte pour bonne reponse
- `.wrong-shake` : secousse rouge pour mauvaise reponse
- `.flying-star` : animation etoile volante (translateY + fadeOut)
- `.bounce-in` : animation rebond a l'apparition

### Drag & Drop
- `.drag-item` : items draggables avec curseur grab
- `.drop-target` : zones de depot avec bordure pointillee
- `.ui-droppable-hover` : surbrillance au survol

### Responsive
- **Tablettes** (< 992px) : grilles 2 colonnes, font-size reduit
- **Mobile** (< 768px) : grilles 1 colonne, padding reduit
- **Petit mobile** (< 480px) : font-size minimal, cards pleine largeur
