<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->group('api', function ($routes) {
    // Coasters
    $routes->get('coasters', 'API\CoasterController::index');
    $routes->get('coasters/(:num)', 'API\CoasterController::show/$1');
    $routes->post('coasters', 'API\CoasterController::create');
    $routes->put('coasters/(:num)', 'API\CoasterController::update/$1');
    $routes->delete('coasters/(:num)', 'API\CoasterController::delete/$1');
    $routes->get('coasters/(:num)/analyze', 'API\CoasterController::analyze/$1');

    // Wagons
    $routes->get('coasters/(:num)/wagons', 'API\WagonController::index/$1');
    $routes->post('coasters/(:num)/wagons', 'API\WagonController::create/$1');
    $routes->delete('coasters/(:num)/wagons/(:num)', 'API\WagonController::delete/$1/$2');
});

// Web Routes
$routes->get('/', 'CoasterWebController::index');
$routes->get('coasters', 'CoasterWebController::index');
$routes->get('coasters/new', 'CoasterWebController::new');
$routes->post('coasters', 'CoasterWebController::create');
$routes->get('coasters/(:num)', 'CoasterWebController::show/$1');
$routes->get('coasters/(:num)/edit', 'CoasterWebController::edit/$1');
$routes->post('coasters/(:num)/update', 'CoasterWebController::update/$1');
$routes->post('coasters/(:num)/delete', 'CoasterWebController::delete/$1');

// Wagon routes
$routes->get('coasters/(:num)/wagons/new', 'WagonWebController::new/$1');
$routes->post('coasters/(:num)/wagons', 'WagonWebController::create/$1');
$routes->post('coasters/(:num)/wagons/(:num)/delete', 'WagonWebController::delete/$1/$2');
