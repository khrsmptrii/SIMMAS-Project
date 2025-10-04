<?php

use App\Controllers\dudi;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'login::index');
$routes->post('/login', 'login::auth'); //untuk cek apakah inputan sesuai

$routes->get('daftar', 'registerController::index');
$routes->post('daftar/simpan', 'registerController::simpan');




//Dashboard
$routes->get('/dashboard', 'dashboard::index'); //untuk halaman dashboard


//DUDI
$routes->group('dudi', ['namespace' => 'App\Controllers\dudiController'], function ($routes) {
    $routes->get('admin', 'dudiAdmin::index');
    $routes->get('admin/create_dudi','dudiAdmin::create');
    $routes->post('admin/add','dudiAdmin::store');
    $routes->get('admin/edit/(:num)', 'dudiAdmin::edit/$1');  // form edit
    $routes->post('admin/update/(:num)', 'dudiAdmin::update/$1'); // proses update
    $routes->get('admin/delete/(:num)', 'dudiAdmin::delete/$1');
    $routes->get('admin/restore/(:num)', 'dudiAdmin::restore/$1');


});
//untuk halaman dudi guru dan siswa
$routes->get('/dudi/guru', 'dudiController\dudiGuru::index');



$routes->get('/dudi/siswa', 'dudiController\dudiSiswa::index');
$routes->get('dudi/detail/(:num)', 'dudiController\dudiSiswa::detail/$1');
$routes->get('dudi/daftar/(:num)', 'dudiController\dudiSiswa::daftar/$1');
$routes->post('dudi/simpan-daftar/(:num)', 'dudiController\dudiSiswa::simpanDaftar/$1');






$routes->group('users', ['namespace' => 'App\Controllers\usersController'], function ($routes){
    $routes->get('admin', 'userAdmin::index');
    $routes->get('admin/create_user','userAdmin::create');
    $routes->post('admin/add','userAdmin::store');
    $routes->get('admin/edit/(:num)', 'userAdmin::edit/$1');
    $routes->post('admin/update/(:num)', 'userAdmin::update/$1'); 
    $routes->get('admin/delete/(:num)', 'userAdmin::delete/$1');
});



$routes->get('/settings','setting::index');
$routes->get('/settings/edit/(:num)', 'setting::edit/$1');
$routes->post('/settings/update/(:num)', 'setting::update/$1');




$routes->group('magang', ['namespace' => 'App\Controllers\magangController'], function ($routes) {
    $routes->get('index', 'guruController::index');
    $routes->get('create', 'guruController::create');
    $routes->post('add', 'guruController::store');
    $routes->get('edit/(:num)', 'guruController::edit/$1');
    $routes->post('update/(:num)', 'guruController::update/$1');
    $routes->get('delete/(:num)', 'guruController::delete/$1');
    $routes->get('detail/(:num)', 'guruController::detail/$1');
});


$routes->group('logbook', ['namespace' => 'App\Controllers\logbook'], function ($routes) {
    $routes->get('siswa', 'logbookSiswa::index');
    $routes->get('create', 'logbookSiswa::create');
    $routes->post('simpan', 'logbookSiswa::store');
    $routes->get('edit/(:num)', 'logbookSiswa::edit/$1');
    $routes->post('update/(:num)', 'logbookSiswa::update/$1');
    $routes->get('detail/(:num)','logbookSiswa::detail/$1');
    $routes->get('delete/(:num)', 'logbookSiswa::delete/$1');

});


// Routes untuk guru - logbook
$routes->group('logbook', ['namespace' => 'App\Controllers\logbook'], function ($routes) {
    $routes->get('guru', 'logbookGuru::index'); // list semua logbook siswa bimbingan
    $routes->get('guru/detail/(:num)', 'logbookGuru::detail/$1'); // detail logbook per siswa
    $routes->post('verifikasi/(:num)', 'logbookGuru::verifikasi/$1'); // aksi update status + catatan
});

$routes->get('siswa/data','dataMagangsiswa::index');

//Logout
$routes->get('/logout', 'login::logout'); // untuk logout
