<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Public Frontend Routes
$routes->get('/', 'PengunjungController::index');
$routes->get('pengunjung/kuliner', 'PengunjungController::kuliner');
$routes->get('pengunjung/kuliner/detail/(:num)', 'PengunjungController::detail/$1');

// Auth Routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

// Contributor Panel Routes
$routes->group('contributor', ['filter' => 'auth'], function ($routes) { 
    $routes->get('dashboard', 'ContributorController::index');
    $routes->get('kuliner', 'ContributorController::kuliner');
    $routes->get('kuliner/create', 'KulinerController::create');
    $routes->post('kuliner/store', 'KulinerController::store');
    $routes->get('kuliner/edit/(:num)', 'KulinerController::edit/$1');
    $routes->post('kuliner/update/(:num)', 'KulinerController::update/$1');
    $routes->post('kuliner/delete/(:num)', 'KulinerController::delete/$1');
    
    // 🟢 ROUTE BARU: Dimasukkan ke sini agar aman dari bypass user luar
    $routes->get('kuliner/hide_notif/(:num)', 'ContributorController::hide_notif/$1');
    
    $routes->get('reviews', 'ReviewController::index');
    $routes->post('reviews/save/(:num)', 'ReviewController::save/$1');
    $routes->get('reviews/edit/(:num)', 'ReviewController::edit/$1');
    $routes->post('reviews/update/(:num)', 'ReviewController::update/$1');
    
    $routes->get('favorites', 'FavoriteController::index');
    $routes->post('favorites/toggle/(:num)', 'FavoriteController::toggle/$1');
    $routes->post('favorites/remove/(:num)', 'FavoriteController::remove/$1');
    
    $routes->get('closure_reports/create', 'ClosureReportController::create');
    $routes->post('closure_reports/store', 'ClosureReportController::store');
});

// Admin Panel Routes
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    
    // Categories CRUD
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    // Tags CRUD
    $routes->get('tags', 'TagController::index');
    $routes->get('tags/create', 'TagController::create');
    $routes->post('tags/store', 'TagController::store');
    $routes->get('tags/edit/(:num)', 'TagController::edit/$1');
    $routes->post('tags/update/(:num)', 'TagController::update/$1');
    $routes->post('tags/delete/(:num)', 'TagController::delete/$1');

    // Kuliner Management
    $routes->get('kuliner', 'AdminController::kuliner');
    $routes->get('kuliner/create', 'KulinerController::create');
    $routes->post('kuliner/store', 'KulinerController::store');
    $routes->get('kuliner/edit/(:num)', 'KulinerController::edit/$1');
    $routes->post('kuliner/update/(:num)', 'KulinerController::update/$1');
    $routes->post('kuliner/delete/(:num)', 'KulinerController::delete/$1');
    $routes->get('kuliner/moderation', 'AdminController::moderation');
    $routes->post('kuliner/approve/(:num)', 'AdminController::approve/$1');
    $routes->post('kuliner/reject/(:num)', 'AdminController::reject/$1');
    $routes->post('closure_reports/approve/(:num)', 'AdminController::approveClosure/$1');
    $routes->post('closure_reports/reject/(:num)', 'AdminController::rejectClosure/$1');

    // Review moderation
    $routes->get('reviews', 'AdminController::reviews');
    $routes->post('reviews/delete/(:num)', 'AdminController::deleteReview/$1');

    // User management
    $routes->get('users', 'AdminController::users');
    $routes->post('users/update-role/(:num)', 'AdminController::updateUserRole/$1');
    $routes->post('users/delete/(:num)', 'AdminController::deleteUser/$1');
});

// REST API Routes
$routes->get('api/kuliner', 'Api\KulinerController::index');
$routes->get('api/kuliner/(:num)', 'Api\KulinerController::show/$1');
$routes->get('api/geocoding/search', 'Api\GeocodingController::search');
$routes->get('api/geocoding/reverse', 'Api\GeocodingController::reverse');
$routes->get('api/notifications', 'NotificationController::get');