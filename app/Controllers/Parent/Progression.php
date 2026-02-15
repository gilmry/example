<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\ChildModel;
use App\Models\ChildLevelProgressModel;
use App\Models\ChildBadgeModel;
use App\Models\BadgeModel;
use App\Models\GameSessionModel;

/**
 * Progression Controller (Parent)
 *
 * Affiche la progression des enfants : vue d'ensemble,
 * detail par niveau, historique des scores et badges.
 */
class Progression extends BaseController
{
    protected ChildModel $childModel;

    public function __construct()
    {
        $this->childModel = new ChildModel();
    }

    /**
     * Verifie que l'enfant appartient au parent connecte.
     */
    private function getChildOrRedirect(int $childId)
    {
        $child = $this->childModel->find($childId);
        if (! $child || $child['parent_id'] != session()->get('user_id')) {
            return null;
        }
        return $child;
    }

    // ===================== VUE D'ENSEMBLE (#66) =====================

    /**
     * Vue d'ensemble de la progression d'un enfant.
     */
    public function index($childId = null)
    {
        $child = $this->getChildOrRedirect($childId);
        if (! $child) {
            return redirect()->to('/parent/dashboard')->with('error', 'Enfant non trouve.');
        }

        $progressModel = new ChildLevelProgressModel();
        $sessionModel  = new GameSessionModel();

        $progress = $progressModel->getProgressForChild($childId);
        $stats    = $sessionModel->getStatsForChild($childId);

        return view('parent/progression/index', [
            'child'    => $child,
            'progress' => $progress,
            'stats'    => $stats,
        ]);
    }

    // ===================== DETAIL NIVEAU (#67) =====================

    /**
     * Detail de la progression pour un niveau specifique.
     */
    public function levelDetail($childId = null, $levelId = null)
    {
        $child = $this->getChildOrRedirect($childId);
        if (! $child) {
            return redirect()->to('/parent/dashboard')->with('error', 'Enfant non trouve.');
        }

        $sessionModel = new GameSessionModel();
        $sessions = $sessionModel->getByChildAndLevel($childId, $levelId);

        // Recuperer info niveau
        $db = \Config\Database::connect();
        $level = $db->table('levels')->where('id', $levelId)->get()->getRowArray();

        // Progression pour ce niveau
        $progressModel = new ChildLevelProgressModel();
        $levelProgress = $progressModel->where('child_id', $childId)
                                        ->where('level_id', $levelId)
                                        ->first();

        return view('parent/progression/level_detail', [
            'child'         => $child,
            'level'         => $level,
            'sessions'      => $sessions,
            'levelProgress' => $levelProgress,
        ]);
    }

    // ===================== HISTORIQUE (#68) =====================

    /**
     * Historique des scores de l'enfant.
     */
    public function history($childId = null)
    {
        $child = $this->getChildOrRedirect($childId);
        if (! $child) {
            return redirect()->to('/parent/dashboard')->with('error', 'Enfant non trouve.');
        }

        $sessionModel = new GameSessionModel();
        $sessions = $sessionModel->getRecentForChild($childId, 50);

        return view('parent/progression/history', [
            'child'    => $child,
            'sessions' => $sessions,
        ]);
    }

    // ===================== BADGES (#69) =====================

    /**
     * Collection de badges de l'enfant.
     */
    public function badges($childId = null)
    {
        $child = $this->getChildOrRedirect($childId);
        if (! $child) {
            return redirect()->to('/parent/dashboard')->with('error', 'Enfant non trouve.');
        }

        $badgeModel      = new BadgeModel();
        $childBadgeModel = new ChildBadgeModel();

        $allBadges    = $badgeModel->getAll();
        $earnedBadges = $childBadgeModel->getBadgesForChild($childId);

        // Creer un set des IDs de badges gagnes
        $earnedIds = array_column($earnedBadges, 'badge_id');

        return view('parent/progression/badges', [
            'child'      => $child,
            'allBadges'  => $allBadges,
            'earnedIds'  => $earnedIds,
            'earnedBadges' => $earnedBadges,
        ]);
    }
}
