<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Pages;
use App\Controllers\News;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/phpinfo', 'Home::phpInfo');
$routes->get('/phpinit', 'Home::phpInit');

//news
$routes->group('news', function ($routes) {
    $routes->get('/', [News::class, 'index']);   
    $routes->get('create', [News::class, 'create']); 
    $routes->get('(:segment)/edit', [News::class, 'edit']);
    $routes->post('/', [News::class, 'store']); 
    $routes->delete('(:segment)', [News::class, 'delete']);
    $routes->put('(:segment)', [News::class, 'update']);  
    $routes->get('(:segment)', [News::class, 'show']);
});

//static pages
$routes->get('pages', [Pages::class, 'index']);
$routes->get('(:segment)', [Pages::class, 'view']);

