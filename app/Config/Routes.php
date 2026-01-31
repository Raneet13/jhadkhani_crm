<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Admin::index');
$routes->get('/admin', 'Admin::index');
$routes->post('/admin/login', 'Admin::loginAuth');
$routes->setAutoRoute(true);
