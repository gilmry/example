<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * AdminFilter
 *
 * Verifie que l'utilisateur connecte a le role 'admin'.
 * Redirige vers la page de connexion si non admin.
 */
class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Pas connecte → login
        if (! $session->get('user_id')) {
            return redirect()->to('/auth/login')
                             ->with('error', 'Veuillez vous connecter.');
        }

        // Pas admin → acces refuse
        if ($session->get('user_role') !== 'admin') {
            return redirect()->to('/auth/login')
                             ->with('error', 'Acces reserve aux administrateurs.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Pas d'action apres la requete
    }
}
