
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', function () {
    return redirect()->to('/dashboard');
});

$routes->get('dashboard', function () {
    return view('dashboard', [
        'title'   => 'Dashboard Admin',
        'heading' => 'Dashboard',
        'active'  => 'dashboard'
    ]);
});

$routes->get('profil', function () {
    return view('profil', [
        'title'   => 'Profil Mahasiswa',
        'heading' => 'Profil Mahasiswa',
        'active'  => 'profil'
    ]);
});
