<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Pages::index');
$routes->get('/pages', 'Pages::index');

// $routes->get('/buku', 'Buku::index');
// $routes->get('/buku/tambah', 'Buku::tambah');
// $routes->get('/buku/ubah/(:num)', 'Buku::ubah/$1');  
// $routes->post('/buku/simpan', 'Buku::simpan');
// $routes->post('/buku/update/(:num)', 'Buku::update/$1');
// $routes->delete('/buku/(:num)', 'Buku::hapus/$1');
// $routes->get('/buku/(:num)', 'Buku::detail/$1');

// $routes->post('/buku/update/(:num)', 'Buku::update/$1');


$routes->get('/jadwal', 'Page::jadwal');
$routes->get('/materi', 'Page::materi');
$routes->get('/progres', 'Page::progres');
$routes->get('/peringkat', 'Page::peringkat');
$routes->get('/profile', 'Page::profile');
$routes->get('/absensi', 'Page::absensi');       
$routes->post('/absensi/kirim', 'Page::kirimAbsensi');
$routes->get('/logout', 'page::logout');

