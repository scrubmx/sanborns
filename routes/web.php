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
$router->get('contact', 'ContactController@create')->name('contact.create');
$router->post('contact', 'ContactController@store')->name('contact.store');
$router->get('errors/{code}', 'ErrorController@show')->name('errors.show');
$router->get('pages/faq', 'PageController@faq')->name('pages.faq');
$router->get('pages/privacy', 'PageController@privacy')->name('pages.privacy');
$router->get('pages/terms', 'PageController@terms')->name('pages.terms');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

$router->auth(['register' => false]);
$router->get('password/create', 'Auth\PasswordController@create')->name('password.create');
$router->post('password', 'Auth\PasswordController@store')->name('password.store');
$router->permanentRedirect('ingresar', 'login');

/*
|--------------------------------------------------------------------------
| Resources
|--------------------------------------------------------------------------
*/

$router->get('search', 'SearchController@index')->name('search.index');

$router->get('account', 'AccountController@edit')->name('account');
$router->patch('account', 'AccountController@update')->name('account.update');

// ARTICLES
$router->get('revista', 'ArticleController@index')->name('articles.index');
$router->get('revista/{article}', 'ArticleController@show')->name('articles.show');
// $router->get('revista/autores/{author}', 'ArticleAuthorController@index')->name('articles.authors.index');

// BENEFITS
$router->get('beneficios', 'BenefitController@index')->name('benefits.index');
$router->get('beneficios/{benefit}', 'BenefitController@show')->name('benefits.show');
//$router->post('beneficios/{benefit}', 'BenefitController@store')->name('benefits.store');
//$router->get('beneficios/{benefit}/pdf', 'BenefitController@pdf')->name('benefits.pdf');

// EXPERIENCES
$router->get('experiencias', 'ExperienceController@index')->name('experiences.index');
$router->get('experiencias/{experience}', 'ExperienceController@show')->name('experiences.show');
//$router->post('experiencias/{slug}', 'ExperienceController@store')->name('experiences.store');
//$router->get('experiencias/{ticket}/pdf', 'ExperienceController@pdf')->name('experiences.pdf');

// EVENTS
$router->get('boletos', 'EventController@index')->name('events.index');
$router->get('boletos/{event}', 'EventController@show')->name('events.show');
//$router->post('boletos/{ticket}', 'EventController@store')->name('tickets.store');
//$router->get('boletos/{ticket}/pdf', 'EventController@pdf')->name('tickets.pdf');

// TRIVIA
$router->get('trivias', 'TriviaController@index')->name('trivias.index');
$router->get('trivias/{trivia}', 'TriviaController@show')->name('trivias.show');
//$router->post('trivias/{trivia}', 'TriviaController@store')->name('trivias.store');

