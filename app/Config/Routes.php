<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');
$routes->get('/contacts', 'ContactController::index');
$routes->post('/contacts/store', 'ContactController::store');
$routes->get('/contacts/edit/(:num)', 'ContactController::edit/$1');
$routes->post('/contacts/update/(:num)', 'ContactController::update/$1');
$routes->post('/contacts/delete/(:num)', 'ContactController::delete/$1');
