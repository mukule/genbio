<?php

use CodeIgniter\Router\RouteCollection;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

$routes->get('/', 'Home::home');
$routes->get('/home', 'Home::home');
$routes->get('events/(:segment)', 'Home::eventDetail/$1');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::store');
$routes->get('/register', 'AuthController::create_account');
$routes->post('/register', 'AuthController::register');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/password', 'AuthController::forgotPassword');
$routes->post('/forgot-password', 'AuthController::resetPassword');

// Reset password via email token
$routes->get('reset-password/(:segment)', 'AuthController::showResetPassword/$1');
$routes->post('reset-password', 'AuthController::updateResetPassword');

/*
|--------------------------------------------------------------------------
| Logged-in Account Management
|--------------------------------------------------------------------------
*/

// Change password (logged-in users)
$routes->get('account/change-password', 'AuthController::changePassword');
$routes->post('account/change-password', 'AuthController::updatePassword');

/*
|--------------------------------------------------------------------------
| Activation
|--------------------------------------------------------------------------
*/

$routes->get('activate/(:any)', 'AuthController::activate/$1');

/*
|--------------------------------------------------------------------------
| Protected Pages
|--------------------------------------------------------------------------
*/

// Home dashboard (authenticated users)
$routes->get('/index', 'Home::index', ['filter' => 'auth']);

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/


$routes->group('admin', ['filter' => 'role:admin'], function ($routes) {

    
    $routes->get('/', 'Home::adminDashboard');
    $routes->get('user-status/(:num)', 'Home::toggleUserStatus/$1');
    $routes->get('user-role/(:num)', 'Home::toggleUserRole/$1');
    $routes->get('events', 'EventController::index');       
    $routes->post('events/save', 'EventController::save');   
    

     $routes->get('events/(:segment)', 'EventController::show/$1'); 

     $routes->post('tickets/save', 'EventController::ticketSave');
     $routes->post('topics/save', 'EventController::saveTopic');
     $routes->post('events/terms/save', 'EventController::saveTerms');
     $routes->get('event_abstracts/(:segment)', 'EventAbstractController::eventAbstracts/$1');
      $routes->get('event_abstract/(:segment)', 'EventAbstractController::view/$1');

});


$routes->group('event', ['filter' => 'auth'], function($routes) {

    $routes->post('register', 'EventMembershipController::apply');

    $routes->get('success', 'EventMembershipController::success');

});


$routes->group('membership', ['filter' => 'auth'], function($routes) {
    $routes->get('pay/(:segment)', 'EventMembershipController::initiatePayment/$1');
    $routes->get('ipn', 'EventMembershipController::ipn');
    $routes->post('ipn', 'EventMembershipController::ipn');
   

});

 $routes->get('pesapal/ipn', 'EventMembershipController::ipn');
 
 $routes->post('pesapal/ipn', 'EventMembershipController::ipn');


 $routes->get('payment/complete', 'EventMembershipController::paymentComplete');

 $routes->get('ticket/download/(:num)', 'TicketController::download/$1');
  $routes->get('membership/invoice/(:num)', 'TicketController::invoice/$1');
  $routes->get('ticket/verify/(:any)', 'EventMembershipController::verify/$1');


  $routes->group('abstracts', ['filter' => 'auth'], function ($routes) {

    // My abstracts (user dashboard)
    $routes->get('/', 'EventAbstractController::myAbstracts');

    // Show submission form (event UUID)
    $routes->get('submit/(:segment)', 'EventAbstractController::create/$1');

    // Handle submission
    $routes->post('submit', 'EventAbstractController::submit');

    // Admin/organizer views (optional but useful)
    $routes->get('event/(:num)', 'EventAbstractController::eventAbstracts/$1');
    $routes->get('view/(:num)', 'EventAbstractController::view/$1');

    // Actions
    $routes->post('accept/(:num)', 'EventAbstractController::accept/$1');
    $routes->post('reject/(:num)', 'EventAbstractController::reject/$1');
    $routes->post('review/(:num)', 'EventAbstractController::review/$1');

});