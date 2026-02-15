<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * AuthFilter
 *
 * Verifie qu'un utilisateur est connecte (session user_id presente).
 * Redirige vers la page de connexion si non authentifie.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Si aucun user_id en session, rediriger vers login
        if (! $session->get('user_id')) {
            return redirect()->to('/auth/login')
                             ->with('error', 'Veuillez vous connecter pour acceder a cette page.');
        }

        // Verifier que le compte est toujours actif
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($session->get('user_id'));

        if (! $user || ! $user['is_active']) {
            $session->destroy();
            return redirect()->to('/auth/login')
                             ->with('error', 'Votre compte a ete desactive.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Pas d'action apres la requete
    }
}
