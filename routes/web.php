<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProdiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BeritaAcaraController;

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

//Role
$router->get('role', 'RoleController@getAll');
$router->post('role', 'RoleController@create');
$router->put('role', 'RoleController@update');
$router->delete('role', 'RoleController@delete');

//User
$router->get('user', 'UserController@getAll');
$router->post('user', 'UserController@create');
$router->put('user', 'UserController@update');
$router->delete('user', 'UserController@delete');

//Prodi
$router->get('prodi', 'ProdiController@getAll');
$router->post('prodi', 'ProdiController@create');
$router->put('prodi', 'ProdiController@update');
$router->delete('prodi', 'ProdiController@delete');

//Berita Acara
$router->get('berita', 'BeritaAcaraController@getAll');
$router->post('berita', 'BeritaAcaraController@create');
$router->put('berita', 'BeritaAcaraController@update');
$router->delete('berita', 'BeritaAcaraController@delete');
