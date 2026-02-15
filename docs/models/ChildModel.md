# ChildModel - MathKids

## Fichier
`app/Models/ChildModel.php`

## Table
`children`

## Description
Gere les profils enfants lies a un parent.

## Champs autorises
`parent_id`, `name`, `age`, `avatar`, `total_stars`

## Methodes

### getByParent(int $parentId): array
Recupere tous les enfants d'un parent donne.

### updateStars(int $childId, int $starsToAdd): bool
Ajoute des etoiles au total d'un enfant.
