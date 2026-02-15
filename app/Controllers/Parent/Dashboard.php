<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\ChildModel;
use App\Models\GameSessionModel;
use App\Models\ChildLevelProgressModel;

/**
 * Dashboard Controller (Parent)
 *
 * Affiche le tableau de bord parent avec la liste des enfants
 * et des statistiques rapides.
 */
class Dashboard extends BaseController
{
    /**
     * Tableau de bord principal du parent.
     * Affiche la liste des enfants avec stats rapides.
     */
    public function index()
    {
        $parentId = session()->get('user_id');

        $childModel   = new ChildModel();
        $sessionModel = new GameSessionModel();
        $progressModel = new ChildLevelProgressModel();

        $children = $childModel->getByParent($parentId);

        // Enrichir chaque enfant avec des stats rapides
        foreach ($children as &$child) {
            $child['stats'] = $sessionModel->getStatsForChild($child['id']);
            $child['progress'] = $progressModel->getProgressForChild($child['id']);

            // Calculer le nombre de niveaux completes
            $child['levels_completed'] = 0;
            foreach ($child['progress'] as $p) {
                if ($p['is_completed']) {
                    $child['levels_completed']++;
                }
            }
        }

        return view('parent/dashboard', [
            'children' => $children,
        ]);
    }
}
