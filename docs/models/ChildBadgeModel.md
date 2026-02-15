# ChildBadgeModel - MathKids

## Fichier
`app/Models/ChildBadgeModel.php`

## Table
`child_badges`

## Description
Gere l'attribution des badges aux enfants (relation N:N children ↔ badges).

## Champs autorises
`child_id`, `badge_id`, `earned_at`

## Methodes

### getBadgesForChild(int $childId): array
Retourne tous les badges gagnes par un enfant avec details (JOIN badges).

### awardBadge(int $childId, int $badgeId): bool
Attribue un badge a un enfant (ignore si deja possede grace a UNIQUE constraint).
