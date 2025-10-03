<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/signup', 'auth\auth::index');
$routes->post('/register', 'auth\auth::register');
$routes->get('/formlogin', 'auth\auth::formLogin');
$routes->post('/login', 'auth\auth::login');
$routes->post('/logout', 'auth\auth::logout');

$routes->get('/admin', 'superAdmin\adminDashboard::index', ['filter' => 'role:admin']);
$routes->get('/userProfile', 'userProfile\Profile::index', ['filter' => 'role:user']);

