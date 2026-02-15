<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * BadgeModel
 *
 * Gere les badges disponibles dans le jeu.
 * Fournit des methodes pour lister les badges
 * et verifier/attribuer les badges merites.
 */
class BadgeModel extends Model
{
    protected $table            = 'badges';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useTimestamps = false;

    protected $allowedFields = [
        'name',
        'description',
        'image',
        'criteria_type',
        'criteria_value',
        'created_at',
    ];

    // ===================== METHODES =====================

    /**
     * Recupere tous les badges actifs.
     *
     * @return array
     */
    public function getAll(): array
    {
        return $this->orderBy('id', 'ASC')->findAll();
    }

    /**
     * Verifie et attribue automatiquement les badges
     * qu'un enfant a merites.
     *
     * @param int $childId
     * @return array Badges nouvellement attribues
     */
    public function checkAndAward(int $childId): array
    {
        $awarded = [];
        $allBadges = $this->getAll();
        $childBadgeModel = new ChildBadgeModel();

        // Recuperer les donnees de l'enfant
        $childModel = new ChildModel();
        $child = $childModel->find($childId);
        if (! $child) {
            return $awarded;
        }

        $progressModel = new ChildLevelProgressModel();
        $progress = $progressModel->where('child_id', $childId)->findAll();

        foreach ($allBadges as $badge) {
            // Verifier si deja obtenu
            $already = $childBadgeModel->where('child_id', $childId)
                                        ->where('badge_id', $badge['id'])
                                        ->first();
            if ($already) {
                continue;
            }

            $earned = false;

            switch ($badge['criteria_type']) {
                case 'level_complete':
                    // Verifier si le niveau N est complete
                    foreach ($progress as $p) {
                        if ($p['level_id'] == $badge['criteria_value'] && $p['is_completed']) {
                            $earned = true;
                            break;
                        }
                    }
                    break;

                case 'stars_count':
                    // Verifier si l'enfant a accumule assez d'etoiles
                    if ($child['total_stars'] >= $badge['criteria_value']) {
                        $earned = true;
                    }
                    break;

                case 'perfect_score':
                    // Verifier si l'enfant a un score parfait sur N niveaux
                    $db = \Config\Database::connect();
                    $perfectCount = $db->table('game_sessions')
                        ->where('child_id', $childId)
                        ->where('correct_answers = total_questions', null, false)
                        ->where('total_questions >', 0)
                        ->countAllResults();
                    if ($perfectCount >= $badge['criteria_value']) {
                        $earned = true;
                    }
                    break;

                case 'streak':
                    // Verifier les sessions consecutives reussies
                    $db = \Config\Database::connect();
                    $sessions = $db->table('game_sessions')
                        ->where('child_id', $childId)
                        ->orderBy('started_at', 'DESC')
                        ->limit($badge['criteria_value'])
                        ->get()
                        ->getResultArray();

                    if (count($sessions) >= $badge['criteria_value']) {
                        $allPassed = true;
                        foreach ($sessions as $s) {
                            if ($s['total_questions'] > 0) {
                                $score = ($s['correct_answers'] / $s['total_questions']) * 100;
                                if ($score < 70) {
                                    $allPassed = false;
                                    break;
                                }
                            } else {
                                $allPassed = false;
                                break;
                            }
                        }
                        if ($allPassed) {
                            $earned = true;
                        }
                    }
                    break;
            }

            if ($earned) {
                $childBadgeModel->awardBadge($childId, $badge['id']);
                $awarded[] = $badge;
            }
        }

        return $awarded;
    }
}
