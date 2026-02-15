<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * Stats Controller (Admin)
 *
 * Affiche les statistiques globales et par niveau.
 * Fournit des donnees AJAX et un export CSV.
 */
class Stats extends BaseController
{
    // ===================== INDEX (#100) =====================

    /**
     * Page stats globales.
     */
    public function index()
    {
        $db = \Config\Database::connect();

        // Stats par niveau
        $levelStats = $db->table('game_sessions')
            ->select('levels.name as level_name, levels.id as level_id, levels.level_order,
                      COUNT(game_sessions.id) as total_sessions,
                      SUM(game_sessions.correct_answers) as total_correct,
                      SUM(game_sessions.total_questions) as total_questions,
                      AVG(game_sessions.duration_seconds) as avg_duration')
            ->join('levels', 'levels.id = game_sessions.level_id')
            ->where('game_sessions.completed_at IS NOT NULL')
            ->groupBy('game_sessions.level_id')
            ->orderBy('levels.level_order', 'ASC')
            ->get()
            ->getResultArray();

        // Calculer le taux de reussite par niveau
        foreach ($levelStats as &$ls) {
            $ls['success_rate'] = $ls['total_questions'] > 0
                ? round(($ls['total_correct'] / $ls['total_questions']) * 100)
                : 0;
            $ls['avg_duration'] = round($ls['avg_duration']);
        }

        // Top enfants par etoiles
        $topChildren = $db->table('children')
            ->select('children.name, children.total_stars, users.first_name as parent_name')
            ->join('users', 'users.id = children.parent_id')
            ->orderBy('children.total_stars', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return view('admin/stats/index', [
            'levelStats'  => $levelStats,
            'topChildren' => $topChildren,
        ]);
    }

    // ===================== AJAX GLOBAL STATS (#101) =====================

    /**
     * Retourne les stats globales en JSON pour graphiques.
     */
    public function ajaxGlobalStats()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $db = \Config\Database::connect();

        // Sessions par jour (30 derniers jours)
        $dailySessions = $db->table('game_sessions')
            ->select('DATE(started_at) as day, COUNT(*) as count')
            ->where('started_at >=', date('Y-m-d', strtotime('-30 days')))
            ->groupBy('DATE(started_at)')
            ->orderBy('day', 'ASC')
            ->get()
            ->getResultArray();

        // Taux de reussite par niveau
        $rateByLevel = $db->table('game_sessions')
            ->select('levels.name,
                      SUM(game_sessions.correct_answers) as correct,
                      SUM(game_sessions.total_questions) as total')
            ->join('levels', 'levels.id = game_sessions.level_id')
            ->where('game_sessions.completed_at IS NOT NULL')
            ->groupBy('game_sessions.level_id')
            ->orderBy('levels.level_order', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($rateByLevel as &$r) {
            $r['rate'] = $r['total'] > 0 ? round(($r['correct'] / $r['total']) * 100) : 0;
        }

        return $this->response->setJSON([
            'dailySessions' => $dailySessions,
            'rateByLevel'   => $rateByLevel,
        ]);
    }

    // ===================== LEVEL STATS (#102) =====================

    /**
     * Stats detaillees pour un niveau specifique.
     */
    public function levelStats($levelId = null)
    {
        $db = \Config\Database::connect();

        $level = $db->table('levels')->where('id', $levelId)->get()->getRowArray();
        if (! $level) {
            return redirect()->to('/admin/stats')->with('error', 'Niveau non trouve.');
        }

        // Sessions pour ce niveau
        $sessions = $db->table('game_sessions')
            ->select('game_sessions.*, children.name as child_name')
            ->join('children', 'children.id = game_sessions.child_id')
            ->where('game_sessions.level_id', $levelId)
            ->where('game_sessions.completed_at IS NOT NULL')
            ->orderBy('game_sessions.started_at', 'DESC')
            ->limit(50)
            ->get()
            ->getResultArray();

        // Exercices les plus rates
        $hardExercises = $db->table('exercise_attempts')
            ->select('exercises.question_text,
                      COUNT(*) as total_attempts,
                      SUM(CASE WHEN exercise_attempts.is_correct = 0 THEN 1 ELSE 0 END) as wrong_count')
            ->join('exercises', 'exercises.id = exercise_attempts.exercise_id')
            ->where('exercises.level_id', $levelId)
            ->groupBy('exercise_attempts.exercise_id')
            ->orderBy('wrong_count', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        foreach ($hardExercises as &$e) {
            $e['error_rate'] = $e['total_attempts'] > 0
                ? round(($e['wrong_count'] / $e['total_attempts']) * 100)
                : 0;
        }

        return view('admin/stats/level_detail', [
            'level'         => $level,
            'sessions'      => $sessions,
            'hardExercises' => $hardExercises,
        ]);
    }

    // ===================== EXPORT CSV (#103) =====================

    /**
     * Export CSV des sessions de jeu.
     */
    public function exportCsv()
    {
        $db = \Config\Database::connect();

        $sessions = $db->table('game_sessions')
            ->select('game_sessions.id, children.name as child_name, levels.name as level_name,
                      game_sessions.started_at, game_sessions.completed_at,
                      game_sessions.total_score, game_sessions.total_questions,
                      game_sessions.correct_answers, game_sessions.duration_seconds')
            ->join('children', 'children.id = game_sessions.child_id')
            ->join('levels', 'levels.id = game_sessions.level_id')
            ->orderBy('game_sessions.started_at', 'DESC')
            ->get()
            ->getResultArray();

        $filename = 'mathkids_sessions_' . date('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        // BOM UTF-8 pour Excel
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // En-tetes
        fputcsv($output, ['ID', 'Enfant', 'Niveau', 'Debut', 'Fin', 'Score', 'Questions', 'Bonnes reponses', 'Duree (sec)'], ';');

        foreach ($sessions as $s) {
            fputcsv($output, [
                $s['id'],
                $s['child_name'],
                $s['level_name'],
                $s['started_at'],
                $s['completed_at'],
                $s['total_score'],
                $s['total_questions'],
                $s['correct_answers'],
                $s['duration_seconds'],
            ], ';');
        }

        fclose($output);
        exit;
    }
}
