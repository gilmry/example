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
}
