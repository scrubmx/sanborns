<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/* @var \Illuminate\Routing\Router $router */
$router->get('/', 'HomeController@index')->name('home');

$router->auth();
$router->get('ingresar', 'Auth\LoginController@showLoginForm')->name('login');
$router->post('ingresar', 'Auth\LoginController@login')->name('session.store');
$router->get('ingresar/auto', 'Auth\AutoLoginController@login')->name('login.auto');

/*
|--------------------------------------------------------------------------
| Pages
|--------------------------------------------------------------------------
*/

$router->get('page/privacy', 'PageController@privacy')->name('privacy');
$router->get('page/terms', 'PageController@term')->name('terms');
$router->get('page/faq', 'PageController@faq')->name('faq');
