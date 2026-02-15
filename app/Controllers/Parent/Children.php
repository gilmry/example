<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\ChildModel;
use App\Models\ChildLevelProgressModel;
use App\Models\ChildBadgeModel;
use App\Models\GameSessionModel;

/**
 * Children Controller (Parent)
 *
 * Gere les profils enfants : liste, creation, edition,
 * suppression et profil detaille avec statistiques.
 */
class Children extends BaseController
{
    protected ChildModel $childModel;

    public function __construct()
    {
        $this->childModel = new ChildModel();
    }

    // ===================== LISTE (#52) =====================

    /**
     * Liste des enfants du parent connecte.
     */
    public function index()
    {
        $parentId = session()->get('user_id');
        $children = $this->childModel->getByParent($parentId);

        return view('parent/children/index', [
            'children' => $children,
        ]);
    }

    // ===================== CREATION (#53) =====================

    /**
     * Formulaire de creation (GET) ou traitement (POST).
     * Gere aussi l'upload de l'avatar.
     */
    public function create()
    {
        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'name' => 'required|min_length[2]|max_length[100]',
                'age'  => 'required|integer|greater_than_equal_to[4]|less_than_equal_to[12]',
            ];

            // Regle avatar optionnelle
            if ($this->request->getFile('avatar') && $this->request->getFile('avatar')->isValid()) {
                $rules['avatar'] = 'uploaded[avatar]|is_image[avatar]|max_size[avatar,2048]';
            }

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $data = [
                'parent_id' => session()->get('user_id'),
                'name'      => $this->request->getPost('name'),
                'age'       => $this->request->getPost('age'),
            ];

            // Upload avatar
            $avatar = $this->request->getFile('avatar');
            if ($avatar && $avatar->isValid() && ! $avatar->hasMoved()) {
                $newName = $avatar->getRandomName();
                $avatar->move(FCPATH . 'uploads/avatars', $newName);
                $data['avatar'] = $newName;
            }

            $this->childModel->insert($data);
            $childId = $this->childModel->getInsertID();

            // Deverrouiller le premier niveau actif pour le nouvel enfant
            $db = \Config\Database::connect();
            $firstLevel = $db->table('levels')
                             ->where('is_enabled', 1)
                             ->orderBy('level_order', 'ASC')
                             ->limit(1)
                             ->get()
                             ->getRowArray();

            if ($firstLevel) {
                $progressModel = new ChildLevelProgressModel();
                $progressModel->insert([
                    'child_id'    => $childId,
                    'level_id'    => $firstLevel['id'],
                    'is_unlocked' => 1,
                ]);
            }

            return redirect()->to('/parent/children')
                             ->with('success', 'Profil enfant cree avec succes !');
        }

        return view('parent/children/create');
    }

    // ===================== EDITION (#54) =====================

    /**
     * Formulaire d'edition (GET) ou traitement (POST).
     */
    public function edit($id = null)
    {
        $child = $this->childModel->find($id);

        // Verifier que l'enfant existe et appartient au parent
        if (! $child || $child['parent_id'] != session()->get('user_id')) {
            return redirect()->to('/parent/children')
                             ->with('error', 'Enfant non trouve.');
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'name' => 'required|min_length[2]|max_length[100]',
                'age'  => 'required|integer|greater_than_equal_to[4]|less_than_equal_to[12]',
            ];

            if ($this->request->getFile('avatar') && $this->request->getFile('avatar')->isValid()) {
                $rules['avatar'] = 'uploaded[avatar]|is_image[avatar]|max_size[avatar,2048]';
            }

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $data = [
                'name' => $this->request->getPost('name'),
                'age'  => $this->request->getPost('age'),
            ];

            // Upload nouvel avatar
            $avatar = $this->request->getFile('avatar');
            if ($avatar && $avatar->isValid() && ! $avatar->hasMoved()) {
                // Supprimer l'ancien avatar s'il existe
                if ($child['avatar'] && file_exists(FCPATH . 'uploads/avatars/' . $child['avatar'])) {
                    unlink(FCPATH . 'uploads/avatars/' . $child['avatar']);
                }
                $newName = $avatar->getRandomName();
                $avatar->move(FCPATH . 'uploads/avatars', $newName);
                $data['avatar'] = $newName;
            }

            $this->childModel->update($id, $data);

            return redirect()->to('/parent/children')
                             ->with('success', 'Profil enfant mis a jour !');
        }

        return view('parent/children/edit', ['child' => $child]);
    }

    // ===================== SUPPRESSION (#55) =====================

    /**
     * Suppression d'un profil enfant (POST uniquement).
     */
    public function delete($id = null)
    {
        $child = $this->childModel->find($id);

        if (! $child || $child['parent_id'] != session()->get('user_id')) {
            return redirect()->to('/parent/children')
                             ->with('error', 'Enfant non trouve.');
        }

        // Supprimer l'avatar du disque
        if ($child['avatar'] && file_exists(FCPATH . 'uploads/avatars/' . $child['avatar'])) {
            unlink(FCPATH . 'uploads/avatars/' . $child['avatar']);
        }

        $this->childModel->delete($id);

        return redirect()->to('/parent/children')
                         ->with('success', 'Profil enfant supprime.');
    }

    // ===================== PROFIL DETAILLE (#56) =====================

    /**
     * Affiche le profil detaille d'un enfant avec ses stats.
     */
    public function profile($id = null)
    {
        $child = $this->childModel->find($id);

        if (! $child || $child['parent_id'] != session()->get('user_id')) {
            return redirect()->to('/parent/children')
                             ->with('error', 'Enfant non trouve.');
        }

        // Recuperer la progression par niveau
        $progressModel = new ChildLevelProgressModel();
        $progress = $progressModel->getProgressForChild($id);

        // Recuperer les badges gagnes
        $badgeModel = new ChildBadgeModel();
        $badges = $badgeModel->getBadgesForChild($id);

        // Recuperer les dernieres sessions de jeu
        $sessionModel = new GameSessionModel();
        $sessions = $sessionModel->getRecentForChild($id, 5);

        return view('parent/children/profile', [
            'child'    => $child,
            'progress' => $progress,
            'badges'   => $badges,
            'sessions' => $sessions,
        ]);
    }
}
