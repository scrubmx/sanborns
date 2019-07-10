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

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/

$router->get('login', 'Auth\LoginController@showLoginForm')->name('login');
$router->get('login/auto', 'Auth\AutoLoginController@login')->name('login.auto');
$router->post('login', 'Auth\LoginController@login');
$router->any('logout', 'Auth\LoginController@logout')->name('logout');
$router->post('password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
$router->get('password/set', 'Auth\SetPasswordController@create')->name('password.set.create');
$router->post('password/set', 'Auth\SetPasswordController@store')->name('password.set.store');
$router->get('password/reset', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
$router->post('password/reset', 'Auth\ResetPasswordController@reset')->name('password.update');
$router->get('password/reset/{token}', 'Auth\ResetPasswordController@showResetForm')->name('password.reset');


/*
|--------------------------------------------------------------------------
| Pages
|--------------------------------------------------------------------------
*/

$router->get('aviso-de-privacidad', 'PageController@privacy')->name('privacy');
$router->get('terminos-y-condiciones', 'PageController@term')->name('term');
$router->get('preguntas-frecuentes', 'PageController@faq')->name('faq');
