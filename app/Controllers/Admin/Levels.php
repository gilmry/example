<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LevelModel;

/**
 * Levels Controller (Admin)
 *
 * Gere les niveaux de jeu : liste, edition,
 * activation/desactivation.
 */
class Levels extends BaseController
{
    protected LevelModel $levelModel;

    public function __construct()
    {
        $this->levelModel = new LevelModel();
    }

    // ===================== LISTE (#85) =====================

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

    // ===================== EDITION (#86) =====================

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
                'passing_score' => 'required|integer|greater_than[0]',
                'min_age'       => 'required|integer|greater_than_equal_to[4]',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $this->levelModel->update($id, [
                'name'          => $this->request->getPost('name'),
                'description'   => $this->request->getPost('description'),
                'passing_score' => $this->request->getPost('passing_score'),
                'min_age'       => $this->request->getPost('min_age'),
            ]);

            return redirect()->to('/admin/levels')
                             ->with('success', 'Niveau mis a jour.');
        }

        return view('admin/levels/edit', ['level' => $level]);
    }

    // ===================== TOGGLE ENABLED (#87) =====================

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

        return $this->response->setJSON([
            'success'    => true,
            'is_enabled' => $newStatus,
            'message'    => $newStatus ? 'Niveau active.' : 'Niveau desactive.',
        ]);
    }
}
