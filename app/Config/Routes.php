<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index');

$routes->get('/beranda', 'Home::index');

// Melindungi seluruh route mahasiswa dengan filter auth
$routes->group('mahasiswa', ['filter' => 'auth'], function ($routes) {

    // Menampilkan seluruh mahasiswa
    $routes->get('/', 'Mahasiswa::index');

    // Menampilkan formulir tambah
    $routes->get('create', 'Mahasiswa::create');

    // Menyimpan data baru
    $routes->post('store', 'Mahasiswa::store');

    // Menampilkan formulir edit
    $routes->get('edit/(:num)', 'Mahasiswa::edit/$1');

    // Memproses perubahan data
    $routes->post('update/(:num)', 'Mahasiswa::update/$1');

    // Menghapus data
    $routes->post('delete/(:num)', 'Mahasiswa::delete/$1');
});

$routes->get('/dosen', 'Home::dosen');

$routes->get('/mata-kuliah', 'Home::matakuliah');

$routes->get('/tentang', 'Home::tentang');

// Mengatur Routing
$routes->get('/login', 'Auth::login');
$routes->post('/proses-login', 'Auth::prosesLogin');
$routes->get('/logout', 'Auth::logout');


// tanda / itu hanya untuk menamai alamat URL