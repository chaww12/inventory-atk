<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'AuthController::index');
$routes->post('login', 'AuthController::login');
$routes->get('auth/logout', 'AuthController::logout');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');

// Routes for Admin
$routes->group('admin', ['filter' => 'role:admin'], function($routes) {

    $routes->get('dashboard', 'DashboardController::adminDashboard');

    // Categories Routes
    $routes->get('kategori', 'CategoriesController::index');
    $routes->get('kategori/create', 'CategoriesController::create');
    $routes->post('kategori/store', 'CategoriesController::store');
    $routes->get('kategori/edit/(:num)', 'CategoriesController::edit/$1');
    $routes->post('kategori/update/(:num)', 'CategoriesController::update/$1');
    $routes->get('kategori/delete/(:num)', 'CategoriesController::delete/$1');

    // Units Routes
    $routes->get('unit', 'UnitsController::index');
    $routes->get('unit/create', 'UnitsController::create');
    $routes->post('unit/store', 'UnitsController::store');
    $routes->get('unit/edit/(:num)', 'UnitsController::edit/$1');
    $routes->post('unit/update/(:num)', 'UnitsController::update/$1');
    $routes->get('unit/delete/(:num)', 'UnitsController::delete/$1');

    // Supplier Routes
    $routes->get('supplier', 'SuppliersController::index');
    $routes->get('supplier/create', 'SuppliersController::create');
    $routes->post('supplier/store', 'SuppliersController::store');
    $routes->get('supplier/edit/(:num)', 'SuppliersController::edit/$1');
    $routes->post('supplier/update/(:num)', 'SuppliersController::update/$1');
    $routes->get('supplier/delete/(:num)', 'SuppliersController::delete/$1');

    // Items Routes
    $routes->get('barang', 'ItemsController::index');
    $routes->get('barang/create', 'ItemsController::create');
    $routes->post('barang/store', 'ItemsController::store');
    $routes->get('barang/edit/(:num)', 'ItemsController::edit/$1');
    $routes->post('barang/update/(:num)', 'ItemsController::update/$1');
    $routes->get('barang/delete/(:num)', 'ItemsController::delete/$1');

    // Incoming Goods Routes
    $routes->get('barangmasuk', 'IncomingGoodsController::index');
    $routes->get('barangmasuk/create', 'IncomingGoodsController::create');
    $routes->post('barangmasuk/store', 'IncomingGoodsController::store');
    $routes->get('barangmasuk/edit/(:num)', 'IncomingGoodsController::edit/$1');
    $routes->post('barangmasuk/update/(:num)', 'IncomingGoodsController::update/$1');
    $routes->get('barangmasuk/delete/(:num)', 'IncomingGoodsController::delete/$1');

    // Requests Routes
    $routes->get('permintaan', 'RequestsController::index');
    $routes->get('permintaan/confirm/(:num)', 'RequestsController::confirm/$1');
    $routes->get('permintaan/reject/(:num)', 'RequestsController::reject/$1');

    // User Management Routes
    $routes->get('users', 'UsersController::index');
    $routes->get('users/toggleStatus/(:num)', 'UsersController::toggleStatus/$1');

    // Reports Routes
    $routes->get('laporan/barangmasuk', 'IncomingGoodsController::report');
    $routes->get('laporan/barangkeluar', 'RequestsController::report');
});

// Routes for Staff
$routes->group('staff', ['filter' => 'role:pegawai', 'filter' => 'activeUser'], function($routes) {

    // Dashboard and Items Routes
    $routes->get('dashboard', 'DashboardController::staffDashboard');
    $routes->get('barang', 'ItemsController::staffIndex');

    // Requests Routes
    $routes->get('permintaan', 'RequestsController::staffIndex');
    $routes->get('permintaan/create', 'RequestsController::staffCreate');
    $routes->post('permintaan/store', 'RequestsController::staffStore');
    $routes->get('permintaan/edit/(:num)', 'RequestsController::staffEdit/$1');
    $routes->post('permintaan/update/(:num)', 'RequestsController::staffUpdate/$1');
});




