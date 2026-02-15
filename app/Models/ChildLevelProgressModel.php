<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * ChildLevelProgressModel
 *
 * Gere la progression des enfants par niveau.
 * Fournit des methodes pour recuperer, mettre a jour
 * et deverrouiller les niveaux.
 */
class ChildLevelProgressModel extends Model
{
    protected $table            = 'child_level_progress';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useTimestamps = false;
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'child_id',
        'level_id',
        'best_score',
        'attempts_count',
        'is_unlocked',
        'is_completed',
        'first_completed_at',
        'updated_at',
    ];

    // ===================== METHODES =====================

    /**
     * Recupere la progression d'un enfant pour tous les niveaux,
     * avec les informations du niveau (jointure).
     *
     * @param int $childId
     * @return array
     */
    public function getProgressForChild(int $childId): array
    {
        return $this->select('child_level_progress.*, levels.name as level_name, levels.description as level_description, levels.level_order, levels.passing_score')
                     ->join('levels', 'levels.id = child_level_progress.level_id')
                     ->where('child_level_progress.child_id', $childId)
                     ->where('levels.is_enabled', 1)
                     ->orderBy('levels.level_order', 'ASC')
                     ->findAll();
    }

    /**
     * Deverrouille le niveau suivant pour un enfant.
     *
     * @param int $childId
     * @param int $currentLevelOrder Ordre du niveau actuel
     * @return bool
     */
    public function unlockNextLevel(int $childId, int $currentLevelOrder): bool
    {
        $db = \Config\Database::connect();

        // Trouver le niveau suivant
        $nextLevel = $db->table('levels')
                        ->where('level_order', $currentLevelOrder + 1)
                        ->where('is_enabled', 1)
                        ->get()
                        ->getRowArray();

        if (! $nextLevel) {
            return false;
        }

        // Verifier si deja deverrouille
        $existing = $this->where('child_id', $childId)
                         ->where('level_id', $nextLevel['id'])
                         ->first();

        if ($existing) {
            if (! $existing['is_unlocked']) {
                return $this->update($existing['id'], [
                    'is_unlocked' => 1,
                    'updated_at'  => date('Y-m-d H:i:s'),
                ]);
            }
            return true;
        }

        return (bool) $this->insert([
            'child_id'    => $childId,
            'level_id'    => $nextLevel['id'],
            'is_unlocked' => 1,
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
