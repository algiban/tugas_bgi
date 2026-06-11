<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');


// bbuat bagian tampilkan data mahasiswa
$routes->get('/', 'Home::index');

$routes->get('/mahasiswa', 'Home::index');
$routes->get('/mahasiswa/tambah', 'Home::tambah');
$routes->post('/mahasiswa/simpan', 'Home::simpan');
$routes->get('/mahasiswa/edit/(:segment)', 'Home::edit/$1');
$routes->post('/mahasiswa/update/(:segment)', 'Home::update/$1');
$routes->get('/mahasiswa/hapus/(:segment)', 'Home::hapus/$1');

// Dosen
$routes->get('/dosen', 'Dosen::index');
$routes->get('/dosen/tambah', 'Dosen::tambah');
$routes->post('/dosen/simpan', 'Dosen::simpan');
$routes->get('/dosen/edit/(:segment)', 'Dosen::edit/$1');
$routes->post('/dosen/update/(:segment)', 'Dosen::update/$1');
$routes->get('/dosen/hapus/(:segment)', 'Dosen::hapus/$1');

// Prodi
$routes->get('/prodi', 'Prodi::index');
$routes->get('/prodi/tambah', 'Prodi::tambah');
$routes->post('/prodi/simpan', 'Prodi::simpan');
$routes->get('/prodi/edit/(:segment)', 'Prodi::edit/$1');
$routes->post('/prodi/update/(:segment)', 'Prodi::update/$1');
$routes->get('/prodi/hapus/(:segment)', 'Prodi::hapus/$1');

