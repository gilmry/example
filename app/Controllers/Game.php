<?php

namespace App\Controllers;

use App\Models\ChildModel;
use App\Models\ChildLevelProgressModel;
use App\Models\ExerciseModel;
use App\Models\GameSessionModel;
use App\Models\ExerciseAttemptModel;
use App\Models\BadgeModel;
use App\Models\LevelModel;

/**
 * Game Controller
 *
 * Gere le moteur de jeu : selection niveau, demarrage session,
 * chargement exercices, verification reponses et fin de partie.
 * Toutes les interactions jeu passent par AJAX.
 */
class Game extends BaseController
{
    // ===================== SELECTION NIVEAU (#109) =====================

    /**
     * Affiche la carte des niveaux (verrouilles/deverrouilles)
     * pour l'enfant selectionne.
     */
    public function index($childId = null)
    {
        if (! $childId) {
            return redirect()->to('/parent/dashboard');
        }

        $childModel = new ChildModel();
        $child = $childModel->find($childId);

        if (! $child || $child['parent_id'] != session()->get('user_id')) {
            return redirect()->to('/parent/dashboard')->with('error', 'Enfant non trouve.');
        }

        $progressModel = new ChildLevelProgressModel();
        $progress = $progressModel->getProgressForChild($childId);

        // Stocker l'enfant actif en session
        session()->set('active_child_id', $childId);
        session()->set('active_child_name', $child['name']);
        session()->set('active_child_avatar', $child['avatar']);
        session()->set('active_child_stars', $child['total_stars']);

        return view('game/level_select', [
            'child'    => $child,
            'progress' => $progress,
        ]);
    }

    // ===================== JOUER (#110) =====================

    /**
     * Demarre une session de jeu pour un niveau.
     * Cree la session en BDD et charge l'interface de jeu.
     */
    public function play($levelId = null)
    {
        $childId = session()->get('active_child_id');
        if (! $childId) {
            return redirect()->to('/parent/dashboard')->with('error', 'Selectionnez un enfant.');
        }

        // Verifier que le niveau existe et est actif
        $levelModel = new LevelModel();
        $level = $levelModel->find($levelId);
        if (! $level || ! $level['is_enabled']) {
            return redirect()->to("/game/index/{$childId}")->with('error', 'Ce niveau n\'est pas disponible.');
        }

        // Verifier que le niveau est deverrouille
        $progressModel = new ChildLevelProgressModel();
        $levelProgress = $progressModel->where('child_id', $childId)
                                        ->where('level_id', $levelId)
                                        ->first();

        if (! $levelProgress || ! $levelProgress['is_unlocked']) {
            return redirect()->to("/game/index/{$childId}")->with('error', 'Ce niveau est verrouille.');
        }

        // Charger les exercices aleatoires pour ce niveau
        $exerciseModel = new ExerciseModel();
        $exercises = $exerciseModel->getRandomForLevel($levelId, 10);

        if (empty($exercises)) {
            return redirect()->to("/game/index/{$childId}")->with('error', 'Aucun exercice pour ce niveau.');
        }

        // Creer la session de jeu
        $sessionModel = new GameSessionModel();
        $sessionId = $sessionModel->insert([
            'child_id'        => $childId,
            'level_id'        => $levelId,
            'started_at'      => date('Y-m-d H:i:s'),
            'total_score'     => 0,
            'total_questions' => count($exercises),
            'correct_answers' => 0,
        ]);

        // Stocker les exercices et l'etat en session
        session()->set('game_session_id', $sessionId);
        session()->set('game_exercises', array_column($exercises, 'id'));
        session()->set('game_current_index', 0);
        session()->set('game_level_id', $levelId);

        // Info niveau
        $db = \Config\Database::connect();
        $level = $db->table('levels')->where('id', $levelId)->get()->getRowArray();

        return view('game/play', [
            'sessionId'      => $sessionId,
            'level'          => $level,
            'totalQuestions'  => count($exercises),
        ]);
    }

    // ===================== EXERCICE SUIVANT (#111) =====================

    /**
     * Retourne l'exercice suivant en JSON (AJAX).
     */
    public function nextExercise()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $exerciseIds  = session()->get('game_exercises');
        $currentIndex = session()->get('game_current_index');

        if ($currentIndex >= count($exerciseIds)) {
            return $this->response->setJSON([
                'finished' => true,
                'message'  => 'Tous les exercices sont termines.',
            ]);
        }

        $exerciseModel = new ExerciseModel();
        $exercise = $exerciseModel->find($exerciseIds[$currentIndex]);

        if (! $exercise) {
            return $this->response->setJSON(['error' => 'Exercice introuvable.']);
        }

        // Preparer les donnees selon le type
        $data = [
            'finished'      => false,
            'exercise_id'   => $exercise['id'],
            'question_text' => $exercise['question_text'],
            'question_type' => $exercise['question_type'],
            'points'        => $exercise['points'],
            'time_limit'    => $exercise['time_limit'],
            'image'         => $exercise['image'] ? base_url('images/' . $exercise['image']) : null,
            'current'       => $currentIndex + 1,
            'total'         => count($exerciseIds),
        ];

        // Ajouter les options pour QCM
        if ($exercise['question_type'] === 'multiple_choice') {
            $options = [];
            if ($exercise['option_a'] !== null && $exercise['option_a'] !== '') $options[] = $exercise['option_a'];
            if ($exercise['option_b'] !== null && $exercise['option_b'] !== '') $options[] = $exercise['option_b'];
            if ($exercise['option_c'] !== null && $exercise['option_c'] !== '') $options[] = $exercise['option_c'];
            if ($exercise['option_d'] !== null && $exercise['option_d'] !== '') $options[] = $exercise['option_d'];
            // Melanger les options
            shuffle($options);
            $data['options'] = $options;
        }

        // Ajouter drag_data pour drag_drop
        if ($exercise['question_type'] === 'drag_drop' && $exercise['drag_data']) {
            $data['drag_data'] = json_decode($exercise['drag_data'], true);
        }

        return $this->response->setJSON($data);
    }

    // ===================== VERIFIER REPONSE (#112) =====================

    /**
     * Verifie la reponse soumise par l'enfant (AJAX POST).
     * Enregistre la tentative et retourne le feedback.
     */
    public function checkAnswer()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $exerciseId = $this->request->getPost('exercise_id');
        $answer     = $this->request->getPost('answer');
        $timeSpent  = intval($this->request->getPost('time_spent'));
        $sessionId  = session()->get('game_session_id');
        $childId    = session()->get('active_child_id');

        $exerciseModel = new ExerciseModel();
        $exercise = $exerciseModel->find($exerciseId);

        if (! $exercise || ! $sessionId) {
            return $this->response->setJSON(['error' => 'Donnees invalides.']);
        }

        // Verifier la reponse
        $isCorrect = false;
        if ($exercise['question_type'] === 'drag_drop') {
            // Pour drag_drop, on compare 'all_matched' ou verifier le JSON
            $isCorrect = ($answer === 'all_matched');
        } else {
            // Comparaison insensible a la casse et aux espaces
            $isCorrect = (trim(strtolower($answer)) === trim(strtolower($exercise['correct_answer'])));
        }

        $starsEarned = $isCorrect ? $exercise['points'] : 0;

        // Enregistrer la tentative
        $attemptModel = new ExerciseAttemptModel();
        $attemptModel->insert([
            'session_id'   => $sessionId,
            'exercise_id'  => $exerciseId,
            'child_id'     => $childId,
            'answer_given' => $answer,
            'is_correct'   => $isCorrect ? 1 : 0,
            'time_spent'   => $timeSpent,
            'stars_earned'  => $starsEarned,
            'attempted_at' => date('Y-m-d H:i:s'),
        ]);

        // Mettre a jour la session
        if ($isCorrect) {
            $sessionModel = new GameSessionModel();
            $session = $sessionModel->find($sessionId);
            $sessionModel->update($sessionId, [
                'total_score'     => $session['total_score'] + $starsEarned,
                'correct_answers' => $session['correct_answers'] + 1,
            ]);

            // Mettre a jour les etoiles de l'enfant
            $childModel = new ChildModel();
            $childModel->updateStars($childId, $starsEarned);

            // MAJ session etoiles
            $currentStars = session()->get('active_child_stars') ?? 0;
            session()->set('active_child_stars', $currentStars + $starsEarned);
        }

        // Avancer au prochain exercice
        $currentIndex = session()->get('game_current_index');
        session()->set('game_current_index', $currentIndex + 1);

        return $this->response->setJSON([
            'is_correct'     => $isCorrect,
            'correct_answer' => $exercise['correct_answer'],
            'stars_earned'   => $starsEarned,
            'total_stars'    => session()->get('active_child_stars'),
        ]);
    }

    // ===================== FIN SESSION (#113) =====================

    /**
     * Complete la session de jeu (AJAX POST).
     * Calcule le score final, attribue les badges,
     * deverrouille le niveau suivant si necessaire.
     */
    public function completeSession()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $sessionId = session()->get('game_session_id');
        $childId   = session()->get('active_child_id');
        $levelId   = session()->get('game_level_id');

        if (! $sessionId) {
            return $this->response->setJSON(['error' => 'Session invalide.']);
        }

        $sessionModel = new GameSessionModel();
        $session = $sessionModel->find($sessionId);

        // Calculer la duree
        $startTime = strtotime($session['started_at']);
        $duration  = time() - $startTime;

        // Completer la session
        $sessionModel->update($sessionId, [
            'completed_at'     => date('Y-m-d H:i:s'),
            'duration_seconds' => $duration,
        ]);

        // Mettre a jour la progression du niveau
        $progressModel = new ChildLevelProgressModel();
        $levelProgress = $progressModel->where('child_id', $childId)
                                        ->where('level_id', $levelId)
                                        ->first();

        $db = \Config\Database::connect();
        $level = $db->table('levels')->where('id', $levelId)->get()->getRowArray();

        $newBestScore = false;
        $levelCompleted = false;
        $nextLevelUnlocked = false;

        if ($levelProgress) {
            $updateData = [
                'attempts_count' => $levelProgress['attempts_count'] + 1,
                'updated_at'     => date('Y-m-d H:i:s'),
            ];

            // Nouveau meilleur score ?
            if ($session['total_score'] > $levelProgress['best_score']) {
                $updateData['best_score'] = $session['total_score'];
                $newBestScore = true;
            }

            // Niveau complete ?
            if (! $levelProgress['is_completed'] && $session['total_score'] >= $level['passing_score']) {
                $updateData['is_completed']      = 1;
                $updateData['first_completed_at'] = date('Y-m-d H:i:s');
                $levelCompleted = true;

                // Deverrouiller le niveau suivant
                $nextLevelUnlocked = $progressModel->unlockNextLevel($childId, $level['level_order']);
            }

            $progressModel->update($levelProgress['id'], $updateData);
        }

        // Verifier et attribuer les badges
        $badgeModel = new BadgeModel();
        $newBadges = $badgeModel->checkAndAward($childId);

        // Nettoyer la session de jeu
        session()->remove(['game_session_id', 'game_exercises', 'game_current_index', 'game_level_id']);

        return $this->response->setJSON([
            'session_id'         => $sessionId,
            'total_score'        => $session['total_score'],
            'correct_answers'    => $session['correct_answers'],
            'total_questions'    => $session['total_questions'],
            'duration'           => $duration,
            'new_best_score'     => $newBestScore,
            'level_completed'    => $levelCompleted,
            'next_level_unlocked' => $nextLevelUnlocked,
            'new_badges'         => $newBadges,
        ]);
    }

    // ===================== RESULTATS (#114) =====================

    /**
     * Affiche l'ecran de resultats apres une partie.
     */
    public function results($sessionId = null)
    {
        $sessionModel = new GameSessionModel();
        $session = $sessionModel->find($sessionId);

        if (! $session) {
            return redirect()->to('/parent/dashboard')->with('error', 'Session introuvable.');
        }

        // Verifier que c'est bien l'enfant du parent
        $childModel = new ChildModel();
        $child = $childModel->find($session['child_id']);

        if (! $child || $child['parent_id'] != session()->get('user_id')) {
            return redirect()->to('/parent/dashboard');
        }

        // Recuperer les tentatives
        $attemptModel = new ExerciseAttemptModel();
        $attempts = $attemptModel->getAttemptsBySession($sessionId);

        // Info niveau
        $db = \Config\Database::connect();
        $level = $db->table('levels')->where('id', $session['level_id'])->get()->getRowArray();

        return view('game/results', [
            'session'  => $session,
            'child'    => $child,
            'level'    => $level,
            'attempts' => $attempts,
        ]);
    }
}
