<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ExerciseModel;
use App\Models\LevelModel;

/**
 * Exercises Controller (Admin)
 *
 * CRUD complet pour les exercices : liste DataTables,
 * creation, edition, suppression et activation/desactivation.
 */
class Exercises extends BaseController
{
    protected ExerciseModel $exerciseModel;
    protected LevelModel $levelModel;

    public function __construct()
    {
        $this->exerciseModel = new ExerciseModel();
        $this->levelModel    = new LevelModel();
    }

    // ===================== LISTE (#91) =====================

    /**
     * Page liste des exercices avec DataTables.
     */
    public function index()
    {
        $levels = $this->levelModel->orderBy('level_order', 'ASC')->findAll();

        return view('admin/exercises/index', [
            'levels' => $levels,
        ]);
    }

    // ===================== AJAX LIST (#92) =====================

    /**
     * Retourne les donnees JSON pour DataTables (server-side).
     */
    public function ajaxList()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $db = \Config\Database::connect();

        $draw    = intval($this->request->getVar('draw'));
        $start   = intval($this->request->getVar('start'));
        $length  = intval($this->request->getVar('length'));
        $search  = $this->request->getVar('search')['value'] ?? '';
        $levelId = $this->request->getVar('level_id') ?? '';

        // Builder
        $builder = $db->table('exercises')
            ->select('exercises.*, levels.name as level_name')
            ->join('levels', 'levels.id = exercises.level_id');

        // Filtre par niveau
        if ($levelId !== '') {
            $builder->where('exercises.level_id', intval($levelId));
        }

        // Total sans filtre
        $totalBuilder = $db->table('exercises');
        if ($levelId !== '') {
            $totalBuilder->where('level_id', intval($levelId));
        }
        $totalRecords = $totalBuilder->countAllResults(false);

        // Recherche
        if ($search !== '') {
            $builder->groupStart()
                    ->like('exercises.question_text', $search)
                    ->orLike('exercises.correct_answer', $search)
                    ->groupEnd();
        }

        $filteredRecords = $builder->countAllResults(false);

        // Re-appliquer filtres apres count
        if ($levelId !== '') {
            $builder->where('exercises.level_id', intval($levelId));
        }
        if ($search !== '') {
            $builder->groupStart()
                    ->like('exercises.question_text', $search)
                    ->orLike('exercises.correct_answer', $search)
                    ->groupEnd();
        }

        $exercises = $builder->orderBy('exercises.level_id', 'ASC')
                             ->orderBy('exercises.id', 'ASC')
                             ->limit($length, $start)
                             ->get()
                             ->getResultArray();

        $data = [];
        foreach ($exercises as $e) {
            $data[] = [
                'id'             => $e['id'],
                'level_name'     => esc($e['level_name']),
                'question_text'  => esc(mb_substr($e['question_text'], 0, 50)),
                'question_type'  => $e['question_type'],
                'correct_answer' => esc($e['correct_answer']),
                'points'         => $e['points'],
                'is_active'      => $e['is_active'],
            ];
        }

        return $this->response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data'            => $data,
        ]);
    }

    // ===================== CREATION (#93) =====================

    /**
     * Formulaire de creation (GET) ou traitement (POST).
     */
    public function create()
    {
        $levels = $this->levelModel->orderBy('level_order', 'ASC')->findAll();

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'level_id'       => 'required|integer',
                'question_text'  => 'required|min_length[5]',
                'question_type'  => 'required|in_list[multiple_choice,input,drag_drop]',
                'correct_answer' => 'required',
                'points'         => 'required|integer|greater_than[0]',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $data = [
                'level_id'       => $this->request->getPost('level_id'),
                'question_text'  => $this->request->getPost('question_text'),
                'question_type'  => $this->request->getPost('question_type'),
                'correct_answer' => $this->request->getPost('correct_answer'),
                'option_a'       => $this->request->getPost('option_a'),
                'option_b'       => $this->request->getPost('option_b'),
                'option_c'       => $this->request->getPost('option_c'),
                'option_d'       => $this->request->getPost('option_d'),
                'points'         => $this->request->getPost('points'),
                'time_limit'     => $this->request->getPost('time_limit') ?: null,
                'is_active'      => 1,
            ];

            // Upload image optionnel avec validation (#179)
            $image = $this->request->getFile('image');
            if ($image && $image->isValid() && ! $image->hasMoved()) {
                if (! $this->validate(['image' => 'uploaded[image]|is_image[image]|max_size[image,2048]'])) {
                    return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
                }
                $newName = $image->getRandomName();
                $image->move(FCPATH . 'images', $newName);
                $data['image'] = $newName;
            }

            // Drag data (JSON) pour type drag_drop
            $dragData = $this->request->getPost('drag_data');
            if ($dragData) {
                $data['drag_data'] = $dragData;
            }

            $this->exerciseModel->insert($data);

            return redirect()->to('/admin/exercises')
                             ->with('success', 'Exercice cree avec succes.');
        }

        return view('admin/exercises/create', ['levels' => $levels]);
    }

    // ===================== EDITION (#94) =====================

    /**
     * Formulaire d'edition (GET) ou traitement (POST).
     */
    public function edit($id = null)
    {
        $exercise = $this->exerciseModel->find($id);
        if (! $exercise) {
            return redirect()->to('/admin/exercises')->with('error', 'Exercice non trouve.');
        }

        $levels = $this->levelModel->orderBy('level_order', 'ASC')->findAll();

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'level_id'       => 'required|integer',
                'question_text'  => 'required|min_length[5]',
                'question_type'  => 'required|in_list[multiple_choice,input,drag_drop]',
                'correct_answer' => 'required',
                'points'         => 'required|integer|greater_than[0]',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $data = [
                'level_id'       => $this->request->getPost('level_id'),
                'question_text'  => $this->request->getPost('question_text'),
                'question_type'  => $this->request->getPost('question_type'),
                'correct_answer' => $this->request->getPost('correct_answer'),
                'option_a'       => $this->request->getPost('option_a'),
                'option_b'       => $this->request->getPost('option_b'),
                'option_c'       => $this->request->getPost('option_c'),
                'option_d'       => $this->request->getPost('option_d'),
                'points'         => $this->request->getPost('points'),
                'time_limit'     => $this->request->getPost('time_limit') ?: null,
            ];

            // Upload image avec validation (#179)
            $image = $this->request->getFile('image');
            if ($image && $image->isValid() && ! $image->hasMoved()) {
                if (! $this->validate(['image' => 'uploaded[image]|is_image[image]|max_size[image,2048]'])) {
                    return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
                }
                if ($exercise['image'] && file_exists(FCPATH . 'images/' . $exercise['image'])) {
                    unlink(FCPATH . 'images/' . $exercise['image']);
                }
                $newName = $image->getRandomName();
                $image->move(FCPATH . 'images', $newName);
                $data['image'] = $newName;
            }

            // Drag data
            $dragData = $this->request->getPost('drag_data');
            if ($dragData) {
                $data['drag_data'] = $dragData;
            }

            $this->exerciseModel->update($id, $data);

            return redirect()->to('/admin/exercises')
                             ->with('success', 'Exercice mis a jour.');
        }

        return view('admin/exercises/edit', [
            'exercise' => $exercise,
            'levels'   => $levels,
        ]);
    }

    // ===================== SUPPRESSION (#95) =====================

    /**
     * Suppression d'un exercice (AJAX POST).
     */
    public function delete($id = null)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $exercise = $this->exerciseModel->find($id);
        if (! $exercise) {
            return $this->response->setJSON(['success' => false, 'message' => 'Exercice non trouve.']);
        }

        // Supprimer l'image si elle existe
        if ($exercise['image'] && file_exists(FCPATH . 'images/' . $exercise['image'])) {
            unlink(FCPATH . 'images/' . $exercise['image']);
        }

        $this->exerciseModel->delete($id);

        return $this->response->setJSON(['success' => true, 'message' => 'Exercice supprime.']);
    }

    // ===================== TOGGLE ACTIVE (#96) =====================

    /**
     * Active/desactive un exercice (AJAX POST).
     */
    public function toggleActive($id = null)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $exercise = $this->exerciseModel->find($id);
        if (! $exercise) {
            return $this->response->setJSON(['success' => false, 'message' => 'Exercice non trouve.']);
        }

        $newStatus = $exercise['is_active'] ? 0 : 1;
        $this->exerciseModel->update($id, ['is_active' => $newStatus]);

        return $this->response->setJSON([
            'success'   => true,
            'is_active' => $newStatus,
            'message'   => $newStatus ? 'Exercice active.' : 'Exercice desactive.',
        ]);
    }
}
