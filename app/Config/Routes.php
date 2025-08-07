<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'AuthController::index');
$routes->post('login', 'AuthController::login');
$routes->get('auth/logout', 'AuthController::logout');

//Routes Admin

$routes->get('adminDashboard', 'DashboardController::adminDashboard', ['filter' => 'role:admin']);

// Kategori
$routes->get('/admin/kategori', 'CategoriesController::index');
$routes->get('/admin/kategori/create', 'CategoriesController::create');
$routes->post('/admin/kategori/store', 'CategoriesController::store');
$routes->get('/admin/kategori/edit/(:num)', 'CategoriesController::edit/$1');
$routes->post('/admin/kategori/update/(:num)', 'CategoriesController::update/$1');
$routes->get('/admin/kategori/delete/(:num)', 'CategoriesController::delete/$1');

// Unit
$routes->get('/admin/unit', 'UnitsController::index');
$routes->get('/admin/unit/create', 'UnitsController::create');
$routes->post('/admin/unit/store', 'UnitsController::store');
$routes->get('/admin/unit/edit/(:num)', 'UnitsController::edit/$1');
$routes->post('/admin/unit/update/(:num)', 'UnitsController::update/$1');
$routes->get('/admin/unit/delete/(:num)', 'UnitsController::delete/$1');

//Supplier
$routes->get('/admin/supplier', 'SuppliersController::index');
$routes->get('/admin/supplier/create', 'SuppliersController::create');
$routes->post('/admin/supplier/store', 'SuppliersController::store');
$routes->get('/admin/supplier/edit/(:num)', 'SuppliersController::edit/$1');
$routes->post('/admin/supplier/update/(:num)', 'SuppliersController::update/$1');
$routes->get('/admin/supplier/delete/(:num)', 'SuppliersController::delete/$1');

//Barang
$routes->get('/admin/barang', 'ItemsController::index');
$routes->get('/admin/barang/create', 'ItemsController::create');
$routes->post('/admin/barang/store', 'ItemsController::store');
$routes->get('/admin/barang/edit/(:num)', 'ItemsController::edit/$1');
$routes->post('/admin/barang/update/(:num)', 'ItemsController::update/$1');
$routes->get('/admin/barang/delete/(:num)', 'ItemsController::delete/$1');

//Barang Masuk
$routes->get('admin/barangmasuk', 'IncomingGoodsController::index');
$routes->get('admin/barangmasuk/create', 'IncomingGoodsController::create');
$routes->post('admin/barangmasuk/store', 'IncomingGoodsController::store');
$routes->get('admin/barangmasuk/edit/(:num)', 'IncomingGoodsController::edit/$1');
$routes->post('admin/barangmasuk/update/(:num)', 'IncomingGoodsController::update/$1');
$routes->get('admin/barangmasuk/delete/(:num)', 'IncomingGoodsController::delete/$1');

//Manajemen User
$routes->get('admin/users', 'UsersController::index'); 
$routes->get('admin/users/toggleStatus/(:num)', 'UsersController::toggleStatus/$1');
$routes->get('admin/users/create', 'UsersController::create'); 
$routes->post('admin/users/store', 'UsersController::store');  

//Permintaan Barang
$routes->get('admin/permintaan', 'RequestsController::index');
$routes->get('admin/permintaan/confirm/(:num)', 'RequestsController::confirm/$1');
$routes->get('admin/permintaan/reject/(:num)', 'RequestsController::reject/$1');

//Laporan Barang Masuk
$routes->get('admin/laporan/barangmasuk', 'IncomingGoodsController::report');

//Laporan BarangKeluar
$routes->get('admin/laporan/barangkeluar', 'RequestsController::report');


//Routes Staff

$routes->get('staffDashboard', 'DashboardController::staffDashboard', ['filter' => 'role:pegawai']);
$routes->get('staff/barang', 'ItemsController::staffIndex', ['filter' => 'role:pegawai']);

// Permintaan Barang
$routes->get('staff/permintaan', 'RequestsController::staffIndex', ['filter' => 'role:pegawai']);
$routes->get('staff/permintaan/create', 'RequestsController::staffCreate', ['filter' => 'role:pegawai']);
$routes->post('staff/permintaan/store', 'RequestsController::staffStore', ['filter' => 'role:pegawai']);
$routes->get('staff/permintaan/edit/(:num)', 'RequestsController::staffEdit/$1', ['filter' => 'role:pegawai']);
$routes->post('staff/permintaan/update/(:num)', 'RequestsController::staffUpdate/$1', ['filter' => 'role:pegawai']);
$routes->get('staff/dashboard', 'RequestsController::staffDashboard', ['filter' => 'role:pegawai']);



