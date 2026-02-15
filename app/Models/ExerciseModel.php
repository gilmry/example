<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * ExerciseModel
 *
 * Gere les exercices dans la table `exercises`.
 * Fournit des methodes pour lister, filtrer par niveau
 * et selectionner aleatoirement pour le jeu.
 */
class ExerciseModel extends Model
{
    protected $table            = 'exercises';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'level_id',
        'question_text',
        'question_type',
        'correct_answer',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'image',
        'drag_data',
        'points',
        'time_limit',
        'is_active',
    ];

    // ===================== METHODES =====================

    /**
     * Recupere tous les exercices d'un niveau.
     *
     * @param int $levelId
     * @return array
     */
    public function getByLevel(int $levelId): array
    {
        return $this->where('level_id', $levelId)
                     ->orderBy('id', 'ASC')
                     ->findAll();
    }

    /**
     * Recupere les exercices actifs d'un niveau.
     *
     * @param int $levelId
     * @return array
     */
    public function getActiveByLevel(int $levelId): array
    {
        return $this->where('level_id', $levelId)
                     ->where('is_active', 1)
                     ->orderBy('id', 'ASC')
                     ->findAll();
    }

    /**
     * Recupere N exercices aleatoires actifs pour un niveau.
     * Utilise pour generer une session de jeu.
     *
     * @param int $levelId
     * @param int $count Nombre d'exercices souhaites
     * @return array
     */
    public function getRandomForLevel(int $levelId, int $count = 10): array
    {
        return $this->where('level_id', $levelId)
                     ->where('is_active', 1)
                     ->orderBy('RAND()')
                     ->limit($count)
                     ->findAll();
    }
}
