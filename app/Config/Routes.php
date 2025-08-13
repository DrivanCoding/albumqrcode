<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('login', 'UserController::loginshow');


$routes->group('user', function ($routes) {
    $routes->post('login', 'UserController::login');
});
$routes->group('user', function ($routes) {
    $routes->get('', 'UserController::index');
    $routes->post('create', 'UserController::register');
    $routes->post('update/(:num)', 'UserController::update/$1');
    $routes->get('delete/(:num)', 'UserController::delete/$1');
    $routes->get('logout', 'UserController::logout');
});
   $routes->get('albums/create', 'AlbumController::create');
    $routes->post('albums/create', 'AlbumController::create');
    $routes->get('albums/edit/(:num)', 'AlbumController::edit/$1');
    $routes->get('albums/delete/(:num)', 'AlbumController::delete/$1');
    
    // Médias
    $routes->post('media/upload/(:num)', 'MediaController::upload/$1');
    $routes->get('media/delete/(:num)', 'MediaController::delete/$1');
    $routes->post('media/like', 'MediaController::like');
    
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');
$routes->get('albums/view/(:segment)', 'AlbumController::view/$1');
$routes->get('share/(:segment)/(:any)', 'ShareController::track/$1/$2');
$routes->get('download/qr/(:segment)', 'ShareController::downloadQR/$1');