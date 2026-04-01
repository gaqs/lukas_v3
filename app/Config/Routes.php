<?php

use CodeIgniter\Router\RouteCollection;
use PHPUnit\Metadata\Group;

/**
 * @var RouteCollection $routes
 */
$routes->get('/',               'Home::index');
$routes->get('briefing',        'Home::briefing');
$routes->get('contact',         'Home::contact');
$routes->post('contact/helpme', 'Home::helpme'); // xD

$routes->get('/auth/email_validation',        'Auth\EmailVerification::index');
$routes->post('/auth/send_verification_code', 'Auth\EmailVerification::sendVerificationCode');
$routes->post('/auth/email_validation',       'Auth\EmailVerification::emailValidation');
$routes->get('/auth/destroy',                 'Auth\EmailVerification::destroy');

//no permitir el acceso a no ser que tenga el email verificado
$routes->group('', ['filter' => 'emailVerified'], function ($routes) {
  $routes->get('/auth/register',              'Auth\Register::new');
  $routes->post('/auth/register/create',      'Auth\Register::create');
});

$routes->get('/auth/login',                   'Auth\Login::index');
$routes->post('/auth/access',                 'Auth\Login::authenticate');
$routes->get('/auth/logout',                  'Auth\Login::logout');

$routes->get('/auth/password_reset',          'Auth\PasswordReset::index');
$routes->post('/auth/password_reset/send',    'Auth\PasswordReset::send');
$routes->get('/auth/password_reset/reset',    'Auth\PasswordReset::reset');
$routes->post('/auth/password_reset/update',  'Auth\PasswordReset::update');

$routes->group('profile', ['filter' => 'auth:user,admin'], function ($routes) {
  $routes->get('/',                  'Profile::index');
  $routes->post('update',            'Profile::update');
  $routes->post('update_bank',       'Profile::update_bank');
  $routes->post('update_password',   'Profile::update_password');
});

$routes->group('form', ['filter' => 'auth:user,admin'], function ($routes) {
  $routes->get('new',    'Form::new');
  $routes->post('create', 'Form::create');

  //agregar filtro de que solo usaurio asociado a la id del formulario puede ingresar
  $routes->get('edit/(:num)',    'Form::edit/$1', ['filter' => 'formowner:$1']);
  $routes->post('update/(:num)', 'Form::update/$1', ['filter' => 'formowner:$1']);

  $routes->get('delete/file',     'Form::delete_file');
  $routes->get('export',          'Export::export_user_survey');

  $routes->post('delete/(:num)',  'Form::delete/$1');
});


$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
  $routes->get('/',                         'Admin\Dashboard::index');
  $routes->get('users',                     'Admin\Users::index');
  $routes->get('users/edit/(:num)',         'Admin\Users::edit/$1');
  $routes->post('users/update/(:num)',      'Admin\Users::update/$1');
  $routes->post('users/delete/(:num)',      'Admin\Users::delete/$1');

  $routes->get('surveys',                   'Admin\Surveys::index');
  $routes->get('surveys/edit/(:num)',       'Admin\Surveys::edit/$1');
  $routes->post('surveys/update/(:num)',    'Admin\Surveys::update/$1');

  $routes->get('surveys/show/(:num)',       'Admin\Surveys::show/$1'); //para mostrar por categoria

  $routes->post('surveys/delete/(:num)',    'Admin\Surveys::delete/$1');
  $routes->get('surveys/download',          'Export::download_postulation');
});
