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
        $db = \Config\Database::connect();

        $results = $db->table('levels')
                      ->select('levels.id as level_id, levels.name as level_name, levels.description as level_description, levels.level_order, levels.passing_score, child_level_progress.id, child_level_progress.child_id, COALESCE(child_level_progress.best_score, 0) as best_score, COALESCE(child_level_progress.attempts_count, 0) as attempts_count, COALESCE(child_level_progress.is_unlocked, 0) as is_unlocked, COALESCE(child_level_progress.is_completed, 0) as is_completed, child_level_progress.first_completed_at, child_level_progress.updated_at')
                      ->join('child_level_progress', "child_level_progress.level_id = levels.id AND child_level_progress.child_id = {$db->escape($childId)}", 'left')
                      ->where('levels.is_enabled', 1)
                      ->orderBy('levels.level_order', 'ASC')
                      ->get()
                      ->getResultArray();

        return $results;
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

    /**
     * Synchronise la progression de tous les enfants pour un niveau
     * qui vient d'etre active ou cree.
     *
     * - Si c'est le premier niveau (level_order le plus bas), deverrouille pour tous les enfants.
     * - Sinon, deverrouille pour les enfants ayant complete le niveau precedent.
     *
     * @param int $levelId
     */
    public function syncProgressForLevel(int $levelId): void
    {
        $db = \Config\Database::connect();

        $level = $db->table('levels')->where('id', $levelId)->get()->getRowArray();
        if (! $level) {
            return;
        }

        // Trouver le niveau precedent (par level_order)
        $previousLevel = $db->table('levels')
                            ->where('level_order <', $level['level_order'])
                            ->where('is_enabled', 1)
                            ->orderBy('level_order', 'DESC')
                            ->limit(1)
                            ->get()
                            ->getRowArray();

        // Tous les enfants existants
        $children = $db->table('children')->select('id')->get()->getResultArray();

        foreach ($children as $child) {
            $childId = $child['id'];

            // Verifier si une progression existe deja pour ce niveau
            $existing = $this->where('child_id', $childId)
                             ->where('level_id', $levelId)
                             ->first();

            $shouldUnlock = false;

            if (! $previousLevel) {
                // C'est le premier niveau actif : deverrouiller pour tous
                $shouldUnlock = true;
            } else {
                // Verifier si l'enfant a complete le niveau precedent
                $prevProgress = $this->where('child_id', $childId)
                                     ->where('level_id', $previousLevel['id'])
                                     ->first();

                if ($prevProgress && $prevProgress['is_completed']) {
                    $shouldUnlock = true;
                }
            }

            if ($shouldUnlock && ! $existing) {
                $this->insert([
                    'child_id'    => $childId,
                    'level_id'    => $levelId,
                    'is_unlocked' => 1,
                    'updated_at'  => date('Y-m-d H:i:s'),
                ]);
            } elseif ($shouldUnlock && $existing && ! $existing['is_unlocked']) {
                $this->update($existing['id'], [
                    'is_unlocked' => 1,
                    'updated_at'  => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}
