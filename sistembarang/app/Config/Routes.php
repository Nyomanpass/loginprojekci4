<?php

use CodeIgniter\Router\RouteCollection;

// PUBLIC ROUTES
$routes->get('/', 'AuthController::index');
$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::login');

// PROTECTED ROUTES
$routes->group('', ['filter' => 'auth'], function ($routes) {

    $routes->get('dashboard', 'DashboardController::index');

    $routes->post('logout', 'AuthController::logout');

    $routes->get('barang', 'BarangController::index', ['filter' => 'role:admin,staff']);

    $routes->group('barang', ['filter' => 'role:admin'], function ($routes) {
        $routes->get('create', 'BarangController::create');
        $routes->post('store', 'BarangController::store');
        $routes->get('edit/(:num)', 'BarangController::edit/$1');
        $routes->post('update/(:num)', 'BarangController::update/$1');
        $routes->post('delete/(:num)', 'BarangController::delete/$1');
    });

});
