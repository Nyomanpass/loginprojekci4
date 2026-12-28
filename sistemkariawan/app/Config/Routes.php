<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', static function () {
    return redirect()->to(site_url('login'));
});

$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::login');
$routes->group('', ['filter' => 'auth'], function ($routes) {

    $routes->get('dashboard', 'DashboardController::index');

    $routes->post('logout', 'AuthController::logout');

    $routes->get('karyawan', 'KaryawanController::index', [
        'filter' => 'role:admin,staff'
    ]);

    $routes->group('akun', ['filter' => 'role:admin'], function ($routes) {
        $routes->get('', 'AkunController::index');
        $routes->get('create', 'AkunController::create');
        $routes->post('store', 'AkunController::store');
        $routes->get('edit/(:num)', 'AkunController::edit/$1');
        $routes->post('update/(:num)', 'AkunController::update/$1');
        $routes->post('delete/(:num)', 'AkunController::delete/$1');
    });

    // KHUSUS ADMIN
    $routes->group('karyawan', [
        'filter' => 'role:admin'
    ], function ($routes) {

        $routes->get('create', 'KaryawanController::create');

        $routes->post('store', 'KaryawanController::store');

        $routes->get('edit/(:num)', 'KaryawanController::edit/$1');

        $routes->post('update/(:num)', 'KaryawanController::update/$1');

        $routes->post('delete/(:num)', 'KaryawanController::delete/$1');

    });
});

    // REST API
    $routes->group('api/v1', [
        'filter' => 'apikey'
    ], function ($routes) {

        $routes->post(
            'auth/login',
            'Api\AuthController::login'
        );

    });
