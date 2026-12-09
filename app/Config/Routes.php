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

// Dashboard petugas (wajib login)
$routes->get('petugas', 'Petugas::index', ['filter' => 'auth']);
$routes->get('pelanggan/edit/(:num)', 'Pelanggan::edit/$1', ['filter' => 'auth']);
$routes->post('pelanggan/update/(:num)', 'Pelanggan::update/$1', ['filter' => 'auth']);
$routes->post('pelanggan/status/(:num)', 'Pelanggan::updateStatus/$1', ['filter' => 'auth']);
$routes->get('pelanggan/delete/(:num)', 'Pelanggan::delete/$1', ['filter' => 'auth']);