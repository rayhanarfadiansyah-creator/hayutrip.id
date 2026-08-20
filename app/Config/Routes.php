<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::processLogin');

$routes->get('/register', 'Auth::register');
$routes->post('/register/save', 'Auth::saveRegister');

$routes->get('/logout', 'Auth::logout');

$routes->get('/destinasi', 'Destinasi::index');
$routes->get('/labuanbajo', 'Destinasi::labuanbajo');
$routes->get('/rajaampat', 'Destinasi::rajaampat');
$routes->get('/kuta', 'Destinasi::kuta');


$routes->get('/paket', 'Paket::index');


$routes->get('/booking', 'Booking::index');
$routes->post('/booking/simpan', 'Booking::simpan');
$routes->get('/booking2', 'Booking::booking2');


$routes->get('/pembayaran', 'Pembayaran::index');
$routes->post('/pembayaran/upload', 'Pembayaran::upload');
$routes->get('/konfirmasi', 'Pembayaran::konfirmasi');


$routes->get('/tentang', 'Tentang::index');


$routes->get('/admin', 'Admin::dashboard');
$routes->get('/admin/users', 'Admin::users');
$routes->get('/admin/booking', 'Admin::booking');
$routes->get('/admin/pembayaran', 'Admin::pembayaran');
$routes->get('/admin/paket', 'Admin::paket');
$routes->get('/admin/destinasi', 'Admin::destinasi');

$routes->get('/admin/booking/edit/(:num)', 'Admin::editBooking/$1');
$routes->post('/admin/booking/update/(:num)', 'Admin::updateBooking/$1');

$routes->get('/admin/booking/delete/(:num)', 'Admin::deleteBooking/$1');

$routes->get('/admin/pembayaran/approve/(:num)', 'Admin::approvePembayaran/$1');
$routes->get('/admin/pembayaran/tolak/(:num)', 'Admin::tolakPembayaran/$1');