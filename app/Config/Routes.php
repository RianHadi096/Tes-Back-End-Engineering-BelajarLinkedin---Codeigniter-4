<?php
namespace Config;
use CodeIgniter\Router\RouteCollection;


/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');

//buat route resource untuk user
$routes->resource('user', ['controller' => 'User']);
//buat route resource untuk login
$routes->post('user/login', 'Login::login');
//buat route resource untuk logout
$routes->post('user/logout', 'Logout::logout');
//buat route resource untuk kelas
$routes->resource('classes', ['controller' => 'ClassController']);
//buat route resource untuk enrollment
$routes->resource('enrollment', ['controller' => 'Enrollment']);