<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'CVController::index');
$routes->get('/home', 'CVController::page/home');
$routes->get('/education', 'CVController::page/education');
$routes->get('/experience', 'CVController::page/experience');
$routes->get('/skills', 'CVController::page/skills');
$routes->get('/portfolio', 'CVController::page/portfolio');

