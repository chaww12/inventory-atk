<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'AuthController::index');
$routes->post('login', 'AuthController::login');

$routes->get('adminDashboard', 'DashboardController::adminDashboard', ['filter' => 'role:admin']);
$routes->get('staffDashboard', 'DashboardController::staffDashboard', ['filter' => 'role:pegawai']);
