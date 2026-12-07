<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');


// Administración
$routes->group('sorteo', static function($routes) {
    $routes->get('/', 'SorteoController::index');
    $routes->post('participantes', 'SorteoController::guardar');
    $routes->post('eliminar/(:num)', 'SorteoController::eliminar/$1');
    $routes->post('realizar', 'SorteoController::realizar');
});

// Área pública
$routes->get('regalo/(:segment)', 'SorteoController::participante/$1');
$routes->post('regalo/descubrir', 'SorteoController::descubrir');