<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman awal (form pelanggan + login petugas)
$routes->get('/', 'Auth::login');
$routes->get('daftar', 'Auth::login');
$routes->get('login', 'Auth::login');

// Pelanggan (tanpa login)
$routes->post('daftar/store', 'Daftar::store');
$routes->get('antrian', 'Daftar::antrian');

// Auth petugas
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

// Dashboard berdasarkan role
$routes->get('petugas', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->post('dashboard/assign/(:num)', 'Dashboard::assign/$1', ['filter' => 'auth']);
$routes->post('dashboard/exam/(:num)', 'Dashboard::exam/$1', ['filter' => 'auth']);
$routes->post('dashboard/complete/(:num)', 'Dashboard::complete/$1', ['filter' => 'auth']);

// CRUD lama, tetap tersedia untuk administrator
$routes->get('pelanggan/edit/(:num)', 'Pelanggan::edit/$1', ['filter' => 'auth']);
$routes->post('pelanggan/update/(:num)', 'Pelanggan::update/$1', ['filter' => 'auth']);
$routes->post('pelanggan/status/(:num)', 'Pelanggan::updateStatus/$1', ['filter' => 'auth']);
$routes->get('pelanggan/delete/(:num)', 'Pelanggan::delete/$1', ['filter' => 'auth']);

// Menu administrator per tabel / role
$routes->get('admin/(:segment)', 'Dashboard::adminMenu/$1', ['filter' => 'auth']);
$routes->post('admin/petugas/store', 'Petugas::store', ['filter' => 'auth']);
$routes->post('admin/petugas/update/(:num)', 'Petugas::update/$1', ['filter' => 'auth']);
$routes->get('admin/petugas/delete/(:num)', 'Petugas::delete/$1', ['filter' => 'auth']);