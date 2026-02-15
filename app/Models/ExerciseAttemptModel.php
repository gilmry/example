<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * ExerciseAttemptModel
 *
 * Gere les tentatives de reponse aux exercices.
 * Enregistre chaque reponse donnee par un enfant
 * durant une session de jeu.
 */
class ExerciseAttemptModel extends Model
{
    protected $table            = 'exercise_attempts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useTimestamps = false;

    protected $allowedFields = [
        'session_id',
        'exercise_id',
        'child_id',
        'answer_given',
        'is_correct',
        'time_spent',
        'stars_earned',
        'attempted_at',
    ];

    // ===================== METHODES =====================

    /**
     * Recupere toutes les tentatives d'une session.
     *
     * @param int $sessionId
     * @return array
     */
    public function getAttemptsBySession(int $sessionId): array
    {
        return $this->select('exercise_attempts.*, exercises.question_text, exercises.correct_answer, exercises.question_type')
                     ->join('exercises', 'exercises.id = exercise_attempts.exercise_id')
                     ->where('exercise_attempts.session_id', $sessionId)
                     ->orderBy('exercise_attempts.attempted_at', 'ASC')
                     ->findAll();
    }

    /**
     * Compte les tentatives pour un exercice dans une session.
     *
     * @param int $sessionId
     * @param int $exerciseId
     * @return int
     */
    public function countAttemptsForExercise(int $sessionId, int $exerciseId): int
    {
        return $this->where('session_id', $sessionId)
                     ->where('exercise_id', $exerciseId)
                     ->countAllResults();
    }
}
