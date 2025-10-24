<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Main::index');
$routes->get('main_page', 'Main::main_page');
$routes->get('page2', 'Main::page2');
$routes->get('page3', 'Main::page3');
$routes->get('page4', 'Main::page4');
