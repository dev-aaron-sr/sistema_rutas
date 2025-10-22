<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/Dashboard', 'sistema::index');
$routes->get('/getReportes', 'Sistema::doList');
$routes->get('/Reportes', 'Reportes::index');
$routes->post('/reportes/upload', 'Reportes::doSave');
