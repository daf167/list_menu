<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Makanan::menu');
$routes->get('menu', 'Makanan::menu');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::authenticate');
$routes->get('logout', 'Auth::logout');

$routes->group('admin', ['filter' => 'adminauth'], static function ($routes): void {
    $routes->get('/', 'Makanan::index');

    $routes->group('makanan', static function ($routes): void {
        $routes->get('/', 'Makanan::index');
        $routes->get('create', 'Makanan::create');
        $routes->post('/', 'Makanan::store');
        $routes->get('(:num)/edit', 'Makanan::edit/$1');
        $routes->post('(:num)', 'Makanan::update/$1');
        $routes->post('(:num)/delete', 'Makanan::delete/$1');
    });
});
