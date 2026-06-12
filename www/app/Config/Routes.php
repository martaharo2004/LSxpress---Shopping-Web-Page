<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//Routes related to the sign up page and manage the actions related to this process.
$routes->group('/sign-up', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('', 'sign_up_Controller::sign_up');
    $routes->post('', 'sign_up_Controller::process_sign_up');
});

//Routes related to the sign in page and manage the actions related to this process.
$routes->group('/sign-in', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('', 'sign_in_Controller::sign_in');
    $routes->post('', 'sign_in_Controller::process_sign_in');
    $routes->get('logout', 'sign_in_Controller::logout');
});

//Routes related to the homepage related to render this page.
$routes->group('/', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('', 'homepage_Controller::index', ['filter' => 'nocache']);
});

//Routes related to the search view related to render the view and searching items.
$routes->group('/search', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('', 'search_Controller::index', ['filter' => 'nocache']);
    $routes->post('', 'search_Controller::index', ['filter' => 'nocache']);
});

//Routes related to the cart view and the actions that the user can perform related to the cart.
//The user cannot access this page if is not signed in.
$routes->group('/cart', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('', 'cart_Controller::index', ['filter' => 'sessionFilter:You must be logged in to access the shopping cart.'], ['filter' => 'nocache']);
    $routes->post('addFunds', 'cart_Controller::addFunds', ['filter' => 'sessionFilter:You cannot access this feature if not signed in.']);
    $routes->post('add', 'cart_Controller::addToCart', ['filter' => 'sessionFilter:You cannot add products to your cart if not signed in.']);
    $routes->post('checkout', 'cart_Controller::checkout', ['filter' => 'sessionFilter:You cannot access this feature if not signed in.']);
    $routes->post('takeItem', 'cart_Controller::takeItem', ['filter' => 'sessionFilter:You cannot access this feature if not signed in.']);

});
