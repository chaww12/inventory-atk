<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'AuthController::index');
$routes->post('login', 'AuthController::login');

$routes->get('adminDashboard', 'DashboardController::adminDashboard', ['filter' => 'role:admin']);
$routes->get('staffDashboard', 'DashboardController::staffDashboard', ['filter' => 'role:pegawai']);

//Routes Admin

//Supplier
$routes->get('/admin/supplier', 'SuppliersController::index');
$routes->get('/admin/supplier/create', 'SuppliersController::create');
$routes->post('/admin/supplier/store', 'SuppliersController::store');
$routes->get('/admin/supplier/edit/(:num)', 'SuppliersController::edit/$1');
$routes->post('/admin/supplier/update/(:num)', 'SuppliersController::update/$1');
$routes->get('/admin/supplier/delete/(:num)', 'SuppliersController::delete/$1');