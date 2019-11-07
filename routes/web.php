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

$router->auth(['register' => false]);
$router->permanentRedirect('ingresar', 'login');

/*
|--------------------------------------------------------------------------
| Pages
|--------------------------------------------------------------------------
*/

$router->get('pages/faq', 'PageController@faq')->name('pages.faq');
$router->get('pages/privacy', 'PageController@privacy')->name('pages.privacy');
$router->get('pages/terms', 'PageController@terms')->name('pages.terms');

$router->get('contact', 'ContactController@create')->name('contact.create');
$router->post('contact', 'ContactController@store')->name('contact.store');

$router->get('search', 'SearchController@index')->name('search.index');

$router->get('beneficios', 'BenefitController@index')->name('benefits.index');
$router->get('beneficios/{benefit}', 'BenefitController@show')->name('benefits.show');
