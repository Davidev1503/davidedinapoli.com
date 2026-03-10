<?php
/** @var App\Core\Router $router */

$router->get('/', 'HomeController@index');
$router->get('/chi-sono', 'PersonalInfoController@index');