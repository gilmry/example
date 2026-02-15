<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * ChildModel
 *
 * Gere les operations CRUD sur la table `children`.
 * Fournit des methodes pour recuperer les enfants d'un parent
 * et mettre a jour les etoiles.
 */
class ChildModel extends Model
{
    protected $table            = 'children';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'parent_id',
        'name',
        'age',
        'avatar',
        'total_stars',
    ];

    // ===================== VALIDATION =====================
    protected $validationRules = [
        'parent_id' => 'required|integer',
        'name'      => 'required|min_length[2]|max_length[100]',
        'age'       => 'required|integer|greater_than_equal_to[4]|less_than_equal_to[12]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Le prenom de l\'enfant est obligatoire.',
            'min_length' => 'Le prenom doit contenir au moins 2 caracteres.',
        ],
        'age' => [
            'required'               => 'L\'age est obligatoire.',
            'greater_than_equal_to'  => 'L\'age minimum est 4 ans.',
            'less_than_equal_to'     => 'L\'age maximum est 12 ans.',
        ],
    ];

    // ===================== METHODES =====================

    /**
     * Recupere tous les enfants d'un parent.
     *
     * @param int $parentId
     * @return array
     */
    public function getByParent(int $parentId): array
    {
        return $this->where('parent_id', $parentId)
                     ->orderBy('name', 'ASC')
                     ->findAll();
    }

    /**
     * Met a jour le total d'etoiles d'un enfant.
     *
     * @param int $childId
     * @param int $starsToAdd Nombre d'etoiles a ajouter
     * @return bool
     */
    public function updateStars(int $childId, int $starsToAdd): bool
    {
        $child = $this->find($childId);
        if (! $child) {
            return false;
        }

        return $this->update($childId, [
            'total_stars' => $child['total_stars'] + $starsToAdd,
        ]);
    }
}
