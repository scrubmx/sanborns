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
$router->get('errors/{code}', 'ErrorController@show')->name('errors.show')->where('code', '[0-9]+');
$router->get('pages/faq', 'PageController@faq')->name('pages.faq');
$router->get('pages/privacy', 'PageController@privacy')->name('pages.privacy');
$router->get('pages/terms', 'PageController@terms')->name('pages.terms');
$router->get('solicitud', 'LeadController@create')->name('leads.create');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

$router->auth(['register' => false]);
$router->get('login/{user}', 'Auth\LoginController@autoLogin')->name('login.auto');
$router->get('password/create', 'Auth\PasswordController@create')->name('password.create');
$router->post('password', 'Auth\PasswordController@store')->name('password.store');
$router->permanentRedirect('ingresar', 'login');

/*
|--------------------------------------------------------------------------
| Account
|--------------------------------------------------------------------------
*/

$router->get('account', 'Account\ProfileController@edit')->name('account');
$router->patch('account', 'Account\ProfileController@update')->name('account.update');
$router->patch('account/password', 'Account\PasswordController@update')->name('account.password.update');
$router->get('account/subscription', 'Account\SubscriptionController@edit')->name('account.subscription');
$router->delete('account/subscription', 'Account\SubscriptionController@cancel')->name('account.subscription.cancel');
$router->get('account/benefits', 'Account\BenefitController@index')->name('account.benefits.index');
$router->delete('account/benefits/{benefit}', 'Account\BenefitController@destroy')->name('account.benefits.destroy');
$router->get('account/tickets', 'Account\TicketController@index')->name('account.tickets.index');
$router->get('account/experience', 'Account\ExperienceController@index')->name('account.experiences.index');
$router->delete('account/experience/{experience}', 'Account\ExperienceController@destroy')->name('account.experiences.destroy');

/*
|--------------------------------------------------------------------------
| Resources
|--------------------------------------------------------------------------
*/

$router->get('search', 'SearchController@index')->name('search.index');

// ARTICLES
$router->get('revista', 'ArticleController@index')->name('articles.index');
$router->get('revista/{article}', 'ArticleController@show')->name('articles.show');

// BENEFITS
$router->get('beneficios', 'BenefitController@index')->name('benefits.index');
$router->get('beneficios/{benefit}', 'BenefitController@show')->name('benefits.show');
$router->post('beneficios/{benefit}', 'BenefitController@redeem')->name('benefits.redeem');
$router->get('beneficios/{benefit}/pdf', 'BenefitController@pdf')->name('benefits.pdf');

// EXPERIENCES
$router->get('experiencias', 'ExperienceController@index')->name('experiences.index');
$router->get('experiencias/{experience}', 'ExperienceController@show')->name('experiences.show');
$router->post('experiencias/{experience}', 'ExperienceController@redeem')->name('experiences.redeem');
$router->get('experiencias/{experience}/pdf', 'ExperienceController@pdf')->name('experiences.pdf');

// EVENTS
$router->get('boletos', 'EventController@index')->name('events.index');
$router->get('boletos/{event}', 'EventController@show')->name('events.show');
$router->post('boletos/{event}', 'EventController@redeem')->name('events.redeem');

// TRIVIA
$router->get('concursos', 'TriviaController@index')->name('trivias.index');
$router->get('concursos/{trivia}', 'TriviaController@show')->name('trivias.show');
$router->post('concursos/{trivia}', 'TriviaController@answer')->name('trivias.answer');
