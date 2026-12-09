<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');
$routes->get('/contacts', 'ContactController::index');
$routes->post('/contacts/store', 'ContactController::store');
$routes->get('/contacts/edit/(:num)', 'ContactController::edit/$1');
$routes->post('/contacts/update/(:num)', 'ContactController::update/$1');
$routes->post('/contacts/delete/(:num)', 'ContactController::delete/$1');


$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

$routes->group('contacts', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'ContactController::index');
    $routes->post('store', 'ContactController::store');
    $routes->get('edit/(:num)', 'ContactController::edit/$1');
    $routes->post('update/(:num)', 'ContactController::update/$1');
    $routes->post('delete/(:num)', 'ContactController::delete/$1');
});

$routes->get('api/contacts', 'Api\ContactApiController::index');

$routes->get('users', 'UserController::index');

$routes->get('audit-logs', 'AuditController::index'); // Tambahkan laluan untuk paparan audit log