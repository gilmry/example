<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LevelModel;
use App\Models\ChildLevelProgressModel;

/**
 * Levels Controller (Admin)
 *
 * CRUD complet des niveaux de jeu : liste, creation,
 * edition, suppression, activation/desactivation.
 */
class Levels extends BaseController
{
    protected LevelModel $levelModel;

    public function __construct()
    {
        $this->levelModel = new LevelModel();
    }

    // ===================== LISTE =====================

    /**
     * Liste de tous les niveaux avec stats.
     */
    public function index()
    {
        $levels = $this->levelModel->getAllWithStats();

        return view('admin/levels/index', [
            'levels' => $levels,
        ]);
    }

    // ===================== CREATION =====================

    /**
     * Formulaire de creation (GET) ou traitement (POST).
     */
    public function create()
    {
        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'name'          => 'required|max_length[100]',
                'description'   => 'permit_empty|max_length[500]',
                'difficulty'    => 'required|integer|greater_than[0]|less_than_equal_to[10]',
                'passing_score' => 'required|integer|greater_than[0]',
                'min_age'       => 'required|integer|greater_than_equal_to[4]|less_than_equal_to[12]',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $this->levelModel->insert([
                'name'          => $this->request->getPost('name'),
                'description'   => $this->request->getPost('description'),
                'difficulty'    => $this->request->getPost('difficulty'),
                'level_order'   => $this->levelModel->getNextOrder(),
                'passing_score' => $this->request->getPost('passing_score'),
                'min_age'       => $this->request->getPost('min_age'),
                'is_enabled'    => 1,
            ]);

            // Synchroniser la progression des enfants existants
            $newLevelId = $this->levelModel->getInsertID();
            $progressModel = new ChildLevelProgressModel();
            $progressModel->syncProgressForLevel($newLevelId);

            return redirect()->to('/admin/levels')
                             ->with('success', 'Niveau cree avec succes.');
        }

        return view('admin/levels/create', [
            'nextOrder' => $this->levelModel->getNextOrder(),
        ]);
    }

    // ===================== EDITION =====================

    /**
     * Formulaire d'edition (GET) ou traitement (POST).
     */
    public function edit($id = null)
    {
        $level = $this->levelModel->find($id);
        if (! $level) {
            return redirect()->to('/admin/levels')->with('error', 'Niveau non trouve.');
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'name'          => 'required|max_length[100]',
                'description'   => 'permit_empty|max_length[500]',
                'difficulty'    => 'required|integer|greater_than[0]|less_than_equal_to[10]',
                'passing_score' => 'required|integer|greater_than[0]',
                'min_age'       => 'required|integer|greater_than_equal_to[4]|less_than_equal_to[12]',
                'level_order'   => 'required|integer|greater_than[0]',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            // Verifier si un autre niveau a deja cet ordre
            $newOrder = $this->request->getPost('level_order');
            $conflict = $this->levelModel->where('level_order', $newOrder)
                                          ->where('id !=', $id)
                                          ->first();
            if ($conflict) {
                return redirect()->back()->withInput()->with('errors', [
                    'level_order' => 'Le niveau "' . $conflict['name'] . '" utilise deja l\'ordre ' . $newOrder . '.',
                ]);
            }

            $this->levelModel->update($id, [
                'name'          => $this->request->getPost('name'),
                'description'   => $this->request->getPost('description'),
                'difficulty'    => $this->request->getPost('difficulty'),
                'passing_score' => $this->request->getPost('passing_score'),
                'min_age'       => $this->request->getPost('min_age'),
                'level_order'   => $this->request->getPost('level_order'),
            ]);

            // Synchroniser la progression apres changement d'ordre
            $progressModel = new ChildLevelProgressModel();
            $progressModel->syncProgressForLevel($id);

            return redirect()->to('/admin/levels')
                             ->with('success', 'Niveau mis a jour.');
        }

        return view('admin/levels/edit', ['level' => $level]);
    }

    // ===================== TOGGLE ENABLED =====================

    /**
     * Active/desactive un niveau (AJAX POST).
     */
    public function toggleEnabled($id = null)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $level = $this->levelModel->find($id);
        if (! $level) {
            return $this->response->setJSON(['success' => false, 'message' => 'Niveau non trouve.']);
        }

        $newStatus = $level['is_enabled'] ? 0 : 1;
        $this->levelModel->update($id, ['is_enabled' => $newStatus]);

        // Si on active le niveau, synchroniser la progression des enfants
        if ($newStatus) {
            $progressModel = new ChildLevelProgressModel();
            $progressModel->syncProgressForLevel($id);
        }

        return $this->response->setJSON([
            'success'    => true,
            'is_enabled' => $newStatus,
            'message'    => $newStatus ? 'Niveau active.' : 'Niveau desactive.',
        ]);
    }

    // ===================== SUPPRESSION =====================

    /**
     * Suppression d'un niveau (AJAX POST).
     * Refuse si des sessions de jeu referencent ce niveau.
     */
    public function delete($id = null)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $level = $this->levelModel->find($id);
        if (! $level) {
            return $this->response->setJSON(['success' => false, 'message' => 'Niveau non trouve.']);
        }

        $db = \Config\Database::connect();

        // Verifier s'il y a des sessions de jeu liees
        $sessionCount = $db->table('game_sessions')
            ->where('level_id', $id)
            ->countAllResults();

        if ($sessionCount > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Impossible de supprimer : ' . $sessionCount . ' session(s) de jeu liee(s) a ce niveau.',
            ]);
        }

        // Supprimer les progressions enfant liees
        $db->table('child_level_progress')->where('level_id', $id)->delete();

        // Supprimer les exercices lies
        $db->table('exercises')->where('level_id', $id)->delete();

        // Supprimer le niveau
        $this->levelModel->delete($id);

        return $this->response->setJSON(['success' => true, 'message' => 'Niveau supprime.']);
    }
}
