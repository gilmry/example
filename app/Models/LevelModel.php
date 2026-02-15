<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * LevelModel
 *
 * Gere les niveaux de jeu.
 * Fournit des methodes pour lister les niveaux actifs
 * et recuperer les stats associees.
 */
class LevelModel extends Model
{
    protected $table            = 'levels';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'name',
        'description',
        'difficulty',
        'level_order',
        'is_enabled',
        'min_age',
        'passing_score',
        'badge_image',
    ];

    // ===================== METHODES =====================

    /**
     * Recupere les niveaux actifs tries par ordre.
     *
     * @return array
     */
    public function getEnabledLevels(): array
    {
        return $this->where('is_enabled', 1)
                     ->orderBy('level_order', 'ASC')
                     ->findAll();
    }

    /**
     * Recupere tous les niveaux avec le nombre d'exercices
     * et le nombre de sessions jouees.
     *
     * @return array
     */
    public function getAllWithStats(): array
    {
        $db = \Config\Database::connect();

        $levels = $this->orderBy('level_order', 'ASC')->findAll();

        foreach ($levels as &$level) {
            // Nombre d'exercices actifs
            $level['exercise_count'] = $db->table('exercises')
                ->where('level_id', $level['id'])
                ->where('is_active', 1)
                ->countAllResults(false);

            // Nombre de sessions jouees
            $level['session_count'] = $db->table('game_sessions')
                ->where('level_id', $level['id'])
                ->countAllResults(false);
        }

        return $levels;
    }

    /**
     * Retourne le prochain level_order disponible.
     *
     * @return int
     */
    public function getNextOrder(): int
    {
        $max = $this->selectMax('level_order')->first();

        return ($max['level_order'] ?? 0) + 1;
    }
}
