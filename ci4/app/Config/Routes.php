<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Auth');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

$routes->get('users', 'Users::index', ['filter' => 'auth']);
$routes->get('users/create', 'Users::create', ['filter' => 'auth']);
$routes->post('users/store', 'Users::store', ['filter' => 'auth']);
$routes->get('users/edit/(:num)', 'Users::edit/$1', ['filter' => 'auth']);
$routes->post('users/update/(:num)', 'Users::update/$1', ['filter' => 'auth']);
$routes->get('users/delete/(:num)', 'Users::delete/$1', ['filter' => 'auth']);

$routes->get('employees', 'Employees::index', ['filter' => 'auth']);
$routes->get('employees/create', 'Employees::create', ['filter' => 'auth']);
$routes->post('employees/store', 'Employees::store', ['filter' => 'auth']);
$routes->get('employees/edit/(:num)', 'Employees::edit/$1', ['filter' => 'auth']);
$routes->post('employees/update/(:num)', 'Employees::update/$1', ['filter' => 'auth']);
$routes->get('employees/delete/(:num)', 'Employees::delete/$1', ['filter' => 'auth']);
