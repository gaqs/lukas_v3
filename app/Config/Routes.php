<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/',       'Home::index');
$routes->get('briefing','Home::briefing');

$routes->get('/auth/email_validation',        'Auth\EmailVerification::index');
$routes->post('/auth/send_verification_code', 'Auth\EmailVerification::sendVerificationCode');
$routes->post('/auth/email_validation',       'Auth\EmailVerification::emailValidation');
$routes->get('/auth/destroy',                 'Auth\EmailVerification::destroy');

//no permitir el acceso a no ser que tenga el email verificado
$routes->group('', ['filter' => 'emailVerified'], function ($routes) {
  $routes->get('/auth/register',          'Auth\Register::new');
  $routes->post('/auth/register/create',  'Auth\Register::create');
});

$routes->get('/auth/login',               'Auth\Login::index');
$routes->post('/auth/access',             'Auth\Login::authenticate');
$routes->get('/auth/logout',              'Auth\Login::logout');

$routes->get('/auth/password_reset',          'Auth\PasswordReset::index');
$routes->post('/auth/password_reset/send',    'Auth\PasswordReset::send');
$routes->get('/auth/password_reset/reset',    'Auth\PasswordReset::reset');
$routes->post('/auth/password_reset/update',  'Auth\PasswordReset::update');

$routes->group('profile', ['filter' => 'auth:user'], function($routes){
  $routes->get('/',                  'Profile::index');
  $routes->post('update',            'Profile::update');
  $routes->post('update_bank',       'Profile::update_bank');
  $routes->post('update_password',   'Profile::update_password');
});

$routes->group('form', ['filter' => 'auth:user'], function($routes){
  $routes->get('new',    'Form::new');
  $routes->post('create', 'Form::create');

  //agregar filtro de que solo usaurio asociado a la id del formulario puede ingresar
  $routes->get('edit/(:num)',    'Form::edit/$1', ['filter' => 'formowner:$1']);
  $routes->post('update/(:num)', 'Form::update/$1', ['filter' => 'formowner:$1']);
});



