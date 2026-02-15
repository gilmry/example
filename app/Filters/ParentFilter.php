<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * ParentFilter
 *
 * Verifie que l'utilisateur connecte a le role 'parent'.
 * Redirige vers la page de connexion si non parent.
 */
class ParentFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Pas connecte → login
        if (! $session->get('user_id')) {
            return redirect()->to('/auth/login')
                             ->with('error', 'Veuillez vous connecter.');
        }

        // Pas parent → acces refuse
        if ($session->get('user_role') !== 'parent') {
            return redirect()->to('/auth/login')
                             ->with('error', 'Acces reserve aux parents.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Pas d'action apres la requete
    }
}
