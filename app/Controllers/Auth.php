<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Auth Controller
 *
 * Gere l'authentification : inscription, connexion, deconnexion,
 * mot de passe oublie et reinitialisation.
 */
class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // ===================== INSCRIPTION (#35) =====================

    /**
     * Affiche le formulaire d'inscription (GET)
     * ou traite l'inscription (POST).
     */
    public function register()
    {
        // Si deja connecte, rediriger
        if (session()->get('user_id')) {
            return $this->redirectByRole();
        }

        if ($this->request->getMethod() === 'POST') {
            // Regles de validation pour l'inscription
            $rules = [
                'first_name'       => 'required|min_length[2]|max_length[100]',
                'last_name'        => 'required|min_length[2]|max_length[100]',
                'email'            => 'required|valid_email|is_unique[users.email]',
                'password'         => 'required|min_length[6]',
                'password_confirm' => 'required|matches[password]',
            ];

            $messages = [
                'first_name' => [
                    'required'   => 'Le prenom est obligatoire.',
                    'min_length' => 'Le prenom doit contenir au moins 2 caracteres.',
                ],
                'last_name' => [
                    'required'   => 'Le nom est obligatoire.',
                    'min_length' => 'Le nom doit contenir au moins 2 caracteres.',
                ],
                'email' => [
                    'required'    => 'L\'adresse email est obligatoire.',
                    'valid_email' => 'L\'adresse email n\'est pas valide.',
                    'is_unique'   => 'Cette adresse email est deja utilisee.',
                ],
                'password' => [
                    'required'   => 'Le mot de passe est obligatoire.',
                    'min_length' => 'Le mot de passe doit contenir au moins 6 caracteres.',
                ],
                'password_confirm' => [
                    'required' => 'La confirmation du mot de passe est obligatoire.',
                    'matches'  => 'Les mots de passe ne correspondent pas.',
                ],
            ];

            if (! $this->validate($rules, $messages)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            // Creer l'utilisateur avec role parent
            $this->userModel->insert([
                'first_name' => $this->request->getPost('first_name'),
                'last_name'  => $this->request->getPost('last_name'),
                'email'      => $this->request->getPost('email'),
                'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'role'       => 'parent',
                'is_active'  => 1,
            ]);

            return redirect()->to('/auth/login')
                             ->with('success', 'Inscription reussie ! Vous pouvez maintenant vous connecter.');
        }

        return view('auth/register');
    }

    // ===================== CHECK EMAIL AJAX (#36) =====================

    /**
     * Verifie l'unicite de l'email via AJAX (POST).
     * Retourne une reponse JSON.
     */
    public function checkEmail()
    {
        // Uniquement en AJAX
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Acces interdit.']);
        }

        $email = $this->request->getPost('email');

        if (empty($email)) {
            return $this->response->setJSON(['available' => false, 'message' => 'Email requis.']);
        }

        $exists = $this->userModel->findByEmail($email);

        return $this->response->setJSON([
            'available' => $exists === null,
            'message'   => $exists ? 'Cette adresse email est deja utilisee.' : 'Email disponible.',
        ]);
    }

    // ===================== CONNEXION (#37) =====================

    /**
     * Affiche le formulaire de connexion (GET)
     * ou traite la connexion (POST).
     */
    public function login()
    {
        // Si deja connecte, rediriger
        if (session()->get('user_id')) {
            return $this->redirectByRole();
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'email'    => 'required|valid_email',
                'password' => 'required',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $email    = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            $user = $this->userModel->findByEmail($email);

            // Verifier que l'utilisateur existe et que le mot de passe est correct
            if (! $user || ! password_verify($password, $user['password'])) {
                return redirect()->back()->withInput()
                                 ->with('error', 'Email ou mot de passe incorrect.');
            }

            // Verifier que le compte est actif
            if (! $user['is_active']) {
                return redirect()->back()->withInput()
                                 ->with('error', 'Votre compte a ete desactive. Contactez l\'administrateur.');
            }

            // Creer la session
            session()->set([
                'user_id'    => $user['id'],
                'user_email' => $user['email'],
                'user_role'  => $user['role'],
                'user_name'  => $user['first_name'] . ' ' . $user['last_name'],
                'logged_in'  => true,
            ]);

            return $this->redirectByRole();
        }

        return view('auth/login');
    }

    // ===================== DECONNEXION (#38) =====================

    /**
     * Detruit la session et redirige vers login.
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login')
                         ->with('success', 'Vous avez ete deconnecte avec succes.');
    }

    // ===================== MOT DE PASSE OUBLIE (#39) =====================

    /**
     * Affiche le formulaire de mot de passe oublie (GET)
     * ou genere un token de reinitialisation (POST).
     */
    public function forgotPassword()
    {
        if ($this->request->getMethod() === 'POST') {
            $rules = ['email' => 'required|valid_email'];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $email = $this->request->getPost('email');
            $user  = $this->userModel->findByEmail($email);

            // Toujours afficher un message de succes pour eviter l'enumeration
            if ($user) {
                // Generer un token unique
                $token   = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

                $this->userModel->update($user['id'], [
                    'reset_token'         => $token,
                    'reset_token_expires' => $expires,
                ]);

                // En production, envoyer un email avec le lien
                // Pour le dev, on affiche le lien dans un flash message
                $resetLink = site_url("auth/resetPassword?token={$token}");
                session()->setFlashdata('info', "Lien de reinitialisation (dev) : <a href=\"{$resetLink}\">{$resetLink}</a>");
            }

            return redirect()->back()
                             ->with('success', 'Si cette adresse email existe, un lien de reinitialisation a ete envoye.');
        }

        return view('auth/forgot_password');
    }

    // ===================== REINITIALISATION (#40) =====================

    /**
     * Affiche le formulaire de reinitialisation (GET avec token)
     * ou met a jour le mot de passe (POST).
     */
    public function resetPassword()
    {
        $token = $this->request->getGet('token') ?? $this->request->getPost('token');

        if (empty($token)) {
            return redirect()->to('/auth/forgotPassword')
                             ->with('error', 'Token de reinitialisation manquant.');
        }

        // Verifier le token
        $user = $this->userModel->findByResetToken($token);

        if (! $user) {
            return redirect()->to('/auth/forgotPassword')
                             ->with('error', 'Token invalide ou expire. Veuillez refaire une demande.');
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'password'         => 'required|min_length[6]',
                'password_confirm' => 'required|matches[password]',
            ];

            $messages = [
                'password' => [
                    'required'   => 'Le nouveau mot de passe est obligatoire.',
                    'min_length' => 'Le mot de passe doit contenir au moins 6 caracteres.',
                ],
                'password_confirm' => [
                    'required' => 'La confirmation est obligatoire.',
                    'matches'  => 'Les mots de passe ne correspondent pas.',
                ],
            ];

            if (! $this->validate($rules, $messages)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            // Mettre a jour le mot de passe et supprimer le token
            $this->userModel->update($user['id'], [
                'password'            => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'reset_token'         => null,
                'reset_token_expires' => null,
            ]);

            return redirect()->to('/auth/login')
                             ->with('success', 'Mot de passe reinitialise avec succes. Connectez-vous.');
        }

        return view('auth/reset_password', ['token' => $token]);
    }

    // ===================== UTILITAIRE =====================

    /**
     * Redirige l'utilisateur vers le bon tableau de bord selon son role.
     */
    private function redirectByRole()
    {
        $role = session()->get('user_role');

        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->to('/parent/dashboard');
    }
}
