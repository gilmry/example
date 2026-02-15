<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ChildModel;

/**
 * Users Controller (Admin)
 *
 * Gere la liste des utilisateurs, le detail,
 * l'activation/desactivation et la suppression.
 * Utilise DataTables pour l'affichage server-side.
 */
class Users extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // ===================== LISTE (#77) =====================

    /**
     * Page liste utilisateurs avec DataTables.
     */
    public function index()
    {
        return view('admin/users/index');
    }

    // ===================== AJAX LIST (#78) =====================

    /**
     * Retourne les donnees JSON pour DataTables (server-side).
     */
    public function ajaxList()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $db = \Config\Database::connect();

        // Parametres DataTables
        $draw   = intval($this->request->getGet('draw'));
        $start  = intval($this->request->getGet('start'));
        $length = intval($this->request->getGet('length'));
        $search = $this->request->getGet('search')['value'] ?? '';
        $order  = $this->request->getGet('order') ?? [];

        // Colonnes pour le tri
        $columns = ['id', 'first_name', 'email', 'role', 'is_active', 'created_at'];

        // Total sans filtre
        $totalRecords = $db->table('users')->countAllResults(false);

        // Builder avec filtre recherche
        $builder = $db->table('users');
        if ($search !== '') {
            $builder->groupStart()
                    ->like('first_name', $search)
                    ->orLike('last_name', $search)
                    ->orLike('email', $search)
                    ->groupEnd();
        }

        $filteredRecords = $builder->countAllResults(false);

        // Tri
        if (! empty($order)) {
            $colIdx = intval($order[0]['column']);
            $dir    = $order[0]['dir'] === 'desc' ? 'DESC' : 'ASC';
            if (isset($columns[$colIdx])) {
                $builder->orderBy($columns[$colIdx], $dir);
            }
        } else {
            $builder->orderBy('id', 'DESC');
        }

        // Re-appliquer le filtre apres countAllResults
        if ($search !== '') {
            $builder->groupStart()
                    ->like('first_name', $search)
                    ->orLike('last_name', $search)
                    ->orLike('email', $search)
                    ->groupEnd();
        }

        $users = $builder->limit($length, $start)->get()->getResultArray();

        // Formater les donnees
        $data = [];
        foreach ($users as $u) {
            $data[] = [
                'id'         => $u['id'],
                'name'       => esc($u['first_name'] . ' ' . $u['last_name']),
                'email'      => esc($u['email']),
                'role'       => $u['role'],
                'is_active'  => $u['is_active'],
                'created_at' => date('d/m/Y', strtotime($u['created_at'])),
            ];
        }

        return $this->response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data'            => $data,
        ]);
    }

    // ===================== DETAIL (#79) =====================

    /**
     * Detail d'un utilisateur avec ses enfants.
     */
    public function view($id = null)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Utilisateur non trouve.');
        }

        $childModel = new ChildModel();
        $children = $childModel->getByParent($id);

        return view('admin/users/view', [
            'user'     => $user,
            'children' => $children,
        ]);
    }

    // ===================== TOGGLE ACTIVE (#80) =====================

    /**
     * Active/desactive un utilisateur (AJAX POST).
     */
    public function toggleActive($id = null)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $user = $this->userModel->find($id);
        if (! $user) {
            return $this->response->setJSON(['success' => false, 'message' => 'Utilisateur non trouve.']);
        }

        // Ne pas desactiver son propre compte
        if ($id == session()->get('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Impossible de desactiver votre propre compte.']);
        }

        $newStatus = $user['is_active'] ? 0 : 1;
        $this->userModel->update($id, ['is_active' => $newStatus]);

        return $this->response->setJSON([
            'success'   => true,
            'is_active' => $newStatus,
            'message'   => $newStatus ? 'Utilisateur active.' : 'Utilisateur desactive.',
        ]);
    }

    // ===================== SUPPRESSION (#81) =====================

    /**
     * Suppression d'un utilisateur (POST).
     */
    public function delete($id = null)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Utilisateur non trouve.');
        }

        // Ne pas supprimer son propre compte
        if ($id == session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Impossible de supprimer votre propre compte.');
        }

        $this->userModel->delete($id);

        return redirect()->to('/admin/users')
                         ->with('success', 'Utilisateur supprime avec succes.');
    }
}
