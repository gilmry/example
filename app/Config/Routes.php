<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Routes.php
 *
 * Definition de toutes les routes de l'application MathKids.
 * Organisees par groupe : auth (public), parent, game, admin.
 * Chaque groupe applique les filtres de securite appropries.
 *
 * @var RouteCollection $routes
 */

// ===================== PAGE D'ACCUEIL =====================
$routes->get('/', static function () {
    return redirect()->to('/auth/login');
});

// ===================== ROUTES AUTH (PUBLIQUES) =====================
// #132 - Pas de filtre : accessibles sans connexion
$routes->group('auth', function ($routes) {
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::register');
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::login');
    $routes->post('check-email', 'Auth::checkEmail');
    $routes->get('forgot-password', 'Auth::forgotPassword');
    $routes->post('forgot-password', 'Auth::forgotPassword');
    $routes->get('reset-password/(:any)', 'Auth::resetPassword/$1');
    $routes->post('reset-password/(:any)', 'Auth::resetPassword/$1');
    $routes->get('logout', 'Auth::logout');
});

// ===================== ROUTES PARENT (FILTRE AUTH + PARENT) =====================
// #133 - Filtre auth + parent : accessible uniquement aux parents connectes
$routes->group('parent', ['filter' => ['auth', 'parent']], function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'Parent\Dashboard::index');

    // Gestion enfants
    $routes->get('children', 'Parent\Children::index');
    $routes->get('children/create', 'Parent\Children::create');
    $routes->post('children/create', 'Parent\Children::create');
    $routes->get('children/edit/(:num)', 'Parent\Children::edit/$1');
    $routes->post('children/edit/(:num)', 'Parent\Children::edit/$1');
    $routes->post('children/delete/(:num)', 'Parent\Children::delete/$1');
    $routes->get('children/profile/(:num)', 'Parent\Children::profile/$1');

    // Progression
    $routes->get('progression/(:num)', 'Parent\Progression::index/$1');
    $routes->get('progression/(:num)/level/(:num)', 'Parent\Progression::levelDetail/$1/$2');
    $routes->get('progression/(:num)/history', 'Parent\Progression::history/$1');
    $routes->get('progression/(:num)/badges', 'Parent\Progression::badges/$1');
});

// ===================== ROUTES JEU (FILTRE AUTH + PARENT) =====================
// #134 - Filtre auth + parent : le jeu est accessible aux parents (qui choisissent l'enfant)
$routes->group('game', ['filter' => ['auth', 'parent']], function ($routes) {
    $routes->get('/', 'Game::index');
    $routes->get('index/(:num)', 'Game::index/$1');
    $routes->get('play/(:num)', 'Game::play/$1');
    $routes->post('next-exercise', 'Game::nextExercise');
    $routes->post('check-answer', 'Game::checkAnswer');
    $routes->post('complete-session', 'Game::completeSession');
    $routes->get('results/(:num)', 'Game::results/$1');
});

// ===================== ROUTES ADMIN (FILTRE AUTH + ADMIN) =====================
// #135 - Filtre auth + admin : accessible uniquement aux administrateurs
$routes->group('admin', ['filter' => ['auth', 'admin']], function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Gestion utilisateurs
    $routes->get('users', 'Admin\Users::index');
    $routes->post('users/ajax-list', 'Admin\Users::ajaxList');
    $routes->get('users/view/(:num)', 'Admin\Users::view/$1');
    $routes->post('users/toggle-active/(:num)', 'Admin\Users::toggleActive/$1');
    $routes->post('users/delete/(:num)', 'Admin\Users::delete/$1');

    // Gestion niveaux
    $routes->get('levels', 'Admin\Levels::index');
    $routes->get('levels/create', 'Admin\Levels::create');
    $routes->post('levels/create', 'Admin\Levels::create');
    $routes->get('levels/edit/(:num)', 'Admin\Levels::edit/$1');
    $routes->post('levels/edit/(:num)', 'Admin\Levels::edit/$1');
    $routes->post('levels/toggle-enabled/(:num)', 'Admin\Levels::toggleEnabled/$1');
    $routes->post('levels/delete/(:num)', 'Admin\Levels::delete/$1');

    // Gestion exercices
    $routes->get('exercises', 'Admin\Exercises::index');
    $routes->post('exercises/ajax-list', 'Admin\Exercises::ajaxList');
    $routes->get('exercises/create', 'Admin\Exercises::create');
    $routes->post('exercises/create', 'Admin\Exercises::create');
    $routes->get('exercises/edit/(:num)', 'Admin\Exercises::edit/$1');
    $routes->post('exercises/edit/(:num)', 'Admin\Exercises::edit/$1');
    $routes->post('exercises/delete/(:num)', 'Admin\Exercises::delete/$1');
    $routes->post('exercises/toggle-active/(:num)', 'Admin\Exercises::toggleActive/$1');

    // Statistiques
    $routes->get('stats', 'Admin\Stats::index');
    $routes->get('stats/ajax-global', 'Admin\Stats::ajaxGlobalStats');
    $routes->get('stats/level/(:num)', 'Admin\Stats::levelStats/$1');
    $routes->get('stats/export-csv', 'Admin\Stats::exportCsv');
});
