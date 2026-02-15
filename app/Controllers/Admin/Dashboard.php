<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ChildModel;
use App\Models\GameSessionModel;

/**
 * Dashboard Controller (Admin)
 *
 * Affiche le tableau de bord admin avec les statistiques globales :
 * nombre d'utilisateurs, enfants, sessions, taux de reussite.
 */
class Dashboard extends BaseController
{
    /**
     * Tableau de bord admin avec stats globales.
     */
    public function index()
    {
        $userModel    = new UserModel();
        $childModel   = new ChildModel();
        $sessionModel = new GameSessionModel();
        $db = \Config\Database::connect();

        // Stats utilisateurs
        $totalParents = $userModel->where('role', 'parent')->countAllResults(false);
        $totalAdmins  = $userModel->where('role', 'admin')->countAllResults(false);
        $totalUsers   = $totalParents + $totalAdmins;

        // Stats enfants
        $totalChildren = $childModel->countAllResults(false);

        // Stats sessions
        $totalSessions = $db->table('game_sessions')->countAllResults(false);
        $completedSessions = $db->table('game_sessions')
            ->where('completed_at IS NOT NULL')
            ->countAllResults(false);

        // Taux de reussite global
        $globalStats = $db->table('game_sessions')
            ->selectSum('correct_answers', 'total_correct')
            ->selectSum('total_questions', 'total_questions')
            ->where('completed_at IS NOT NULL')
            ->get()
            ->getRowArray();

        $globalRate = 0;
        if ($globalStats && $globalStats['total_questions'] > 0) {
            $globalRate = round(($globalStats['total_correct'] / $globalStats['total_questions']) * 100);
        }

        // Derniers inscrits
        $recentUsers = $userModel->orderBy('created_at', 'DESC')->limit(5)->findAll();

        // Sessions recentes
        $recentSessions = $db->table('game_sessions')
            ->select('game_sessions.*, children.name as child_name, levels.name as level_name')
            ->join('children', 'children.id = game_sessions.child_id')
            ->join('levels', 'levels.id = game_sessions.level_id')
            ->orderBy('game_sessions.started_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return view('admin/dashboard', [
            'totalUsers'       => $totalUsers,
            'totalParents'     => $totalParents,
            'totalAdmins'      => $totalAdmins,
            'totalChildren'    => $totalChildren,
            'totalSessions'    => $totalSessions,
            'completedSessions' => $completedSessions,
            'globalRate'       => $globalRate,
            'recentUsers'      => $recentUsers,
            'recentSessions'   => $recentSessions,
        ]);
    }
}
