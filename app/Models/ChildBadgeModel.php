<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * ChildBadgeModel
 *
 * Gere les badges obtenus par les enfants.
 * Fournit des methodes pour recuperer et attribuer des badges.
 */
class ChildBadgeModel extends Model
{
    protected $table            = 'child_badges';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useTimestamps = false;

    protected $allowedFields = [
        'child_id',
        'badge_id',
        'earned_at',
    ];

    // ===================== METHODES =====================

    /**
     * Recupere tous les badges gagnes par un enfant,
     * avec les informations du badge (jointure).
     *
     * @param int $childId
     * @return array
     */
    public function getBadgesForChild(int $childId): array
    {
        return $this->select('child_badges.*, badges.name, badges.description, badges.image')
                     ->join('badges', 'badges.id = child_badges.badge_id')
                     ->where('child_badges.child_id', $childId)
                     ->orderBy('child_badges.earned_at', 'DESC')
                     ->findAll();
    }

    /**
     * Attribue un badge a un enfant (si pas deja obtenu).
     *
     * @param int $childId
     * @param int $badgeId
     * @return bool
     */
    public function awardBadge(int $childId, int $badgeId): bool
    {
        // Verifier si deja obtenu
        $existing = $this->where('child_id', $childId)
                         ->where('badge_id', $badgeId)
                         ->first();

        if ($existing) {
            return false;
        }

        return (bool) $this->insert([
            'child_id'  => $childId,
            'badge_id'  => $badgeId,
            'earned_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
