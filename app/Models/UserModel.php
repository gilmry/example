<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * UserModel
 *
 * Gere les operations CRUD sur la table `users`.
 * Fournit des methodes utilitaires pour l'authentification
 * et la reinitialisation de mot de passe.
 */
class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useSoftDeletes   = false;
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'email',
        'password',
        'role',
        'first_name',
        'last_name',
        'is_active',
        'reset_token',
        'reset_token_expires',
    ];

    // ===================== VALIDATION =====================
    protected $validationRules = [
        'email'      => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password'   => 'required|min_length[6]',
        'first_name' => 'required|min_length[2]|max_length[100]',
        'last_name'  => 'required|min_length[2]|max_length[100]',
        'role'       => 'required|in_list[parent,admin]',
    ];

    protected $validationMessages = [
        'email' => [
            'required'    => 'L\'adresse email est obligatoire.',
            'valid_email' => 'L\'adresse email n\'est pas valide.',
            'is_unique'   => 'Cette adresse email est deja utilisee.',
        ],
        'password' => [
            'required'   => 'Le mot de passe est obligatoire.',
            'min_length' => 'Le mot de passe doit contenir au moins 6 caracteres.',
        ],
        'first_name' => [
            'required'   => 'Le prenom est obligatoire.',
            'min_length' => 'Le prenom doit contenir au moins 2 caracteres.',
        ],
        'last_name' => [
            'required'   => 'Le nom est obligatoire.',
            'min_length' => 'Le nom doit contenir au moins 2 caracteres.',
        ],
    ];

    // ===================== METHODES =====================

    /**
     * Recherche un utilisateur par son adresse email.
     *
     * @param string $email
     * @return array|null
     */
    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Recherche un utilisateur par son token de reinitialisation
     * uniquement si le token n'a pas expire.
     *
     * @param string $token
     * @return array|null
     */
    public function findByResetToken(string $token): ?array
    {
        return $this->where('reset_token', $token)
                     ->where('reset_token_expires >=', date('Y-m-d H:i:s'))
                     ->first();
    }
}
