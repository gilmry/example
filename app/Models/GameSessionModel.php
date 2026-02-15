<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * GameSessionModel
 *
 * Gere les sessions de jeu dans la table `game_sessions`.
 * Fournit des methodes pour creer, completer et consulter
 * les sessions de jeu des enfants.
 */
class GameSessionModel extends Model
{
    protected $table            = 'game_sessions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useTimestamps = false;

    protected $allowedFields = [
        'child_id',
        'level_id',
        'started_at',
        'completed_at',
        'total_score',
        'total_questions',
        'correct_answers',
        'duration_seconds',
    ];

    // ===================== METHODES =====================

    /**
     * Recupere les sessions recentes d'un enfant avec le nom du niveau.
     *
     * @param int $childId
     * @param int $limit
     * @return array
     */
    public function getRecentForChild(int $childId, int $limit = 10): array
    {
        return $this->select('game_sessions.*, levels.name as level_name')
                     ->join('levels', 'levels.id = game_sessions.level_id')
                     ->where('game_sessions.child_id', $childId)
                     ->orderBy('game_sessions.started_at', 'DESC')
                     ->limit($limit)
                     ->findAll();
    }

    /**
     * Recupere toutes les sessions d'un enfant pour un niveau donne.
     *
     * @param int $childId
     * @param int $levelId
     * @return array
     */
    public function getByChildAndLevel(int $childId, int $levelId): array
    {
        return $this->where('child_id', $childId)
                     ->where('level_id', $levelId)
                     ->orderBy('started_at', 'DESC')
                     ->findAll();
    }

    /**
     * Recupere les statistiques globales d'un enfant.
     *
     * @param int $childId
     * @return array
     */
    public function getStatsForChild(int $childId): array
    {
        $db = \Config\Database::connect();

        $result = $db->table('game_sessions')
            ->selectSum('total_score', 'total_points')
            ->selectSum('correct_answers', 'total_correct')
            ->selectSum('total_questions', 'total_answered')
            ->selectCount('id', 'total_sessions')
            ->where('child_id', $childId)
            ->where('completed_at IS NOT NULL')
            ->get()
            ->getRowArray();

        return $result ?: [
            'total_points'   => 0,
            'total_correct'  => 0,
            'total_answered' => 0,
            'total_sessions' => 0,
        ];
    }

    /**
     * Recupere toutes les sessions d'un enfant.
     *
     * @param int $childId
     * @return array
     */
    public function getSessionsByChild(int $childId): array
    {
        return $this->select('game_sessions.*, levels.name as level_name')
                     ->join('levels', 'levels.id = game_sessions.level_id')
                     ->where('game_sessions.child_id', $childId)
                     ->orderBy('game_sessions.started_at', 'DESC')
                     ->findAll();
    }

    /**
     * Stats globales : total sessions, enfants actifs, taux moyen.
     *
     * @return array
     */
    public function getGlobalStats(): array
    {
        $db = \Config\Database::connect();

        $stats = $db->table('game_sessions')
            ->selectCount('id', 'total_sessions')
            ->selectSum('correct_answers', 'total_correct')
            ->selectSum('total_questions', 'total_questions')
            ->where('completed_at IS NOT NULL')
            ->get()
            ->getRowArray();

        $activeChildren = $db->table('game_sessions')
            ->selectCount('child_id', 'count', true)
            ->get()
            ->getRowArray();

        return [
            'total_sessions'  => $stats['total_sessions'] ?? 0,
            'total_correct'   => $stats['total_correct'] ?? 0,
            'total_questions' => $stats['total_questions'] ?? 0,
            'active_children' => $activeChildren['count'] ?? 0,
            'global_rate'     => ($stats['total_questions'] ?? 0) > 0
                ? round(($stats['total_correct'] / $stats['total_questions']) * 100)
                : 0,
        ];
    }

    /**
     * Taux de reussite par niveau.
     *
     * @return array
     */
    public function getSuccessRateByLevel(): array
    {
        $db = \Config\Database::connect();

        $results = $db->table('game_sessions')
            ->select('levels.name as level_name, levels.level_order,
                      SUM(game_sessions.correct_answers) as correct,
                      SUM(game_sessions.total_questions) as total')
            ->join('levels', 'levels.id = game_sessions.level_id')
            ->where('game_sessions.completed_at IS NOT NULL')
            ->groupBy('game_sessions.level_id')
            ->orderBy('levels.level_order', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($results as &$r) {
            $r['rate'] = $r['total'] > 0 ? round(($r['correct'] / $r['total']) * 100) : 0;
        }

        return $results;
    }
}
