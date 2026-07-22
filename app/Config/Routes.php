<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'User\Pages::index');
$routes->get('/about', 'User\Pages::about');
$routes->get('/list', 'User\Pages::list');
$routes->get('/contact', 'User\Pages::contact');
$routes->get('/registrasi', 'User\Pages::registrasi');
$routes->post('penyewa/save', 'User\Penyewa::save');

$routes->get('/login', 'User\Pages::login');
$routes->post('penyewa/loginProcess', 'User\Auth::loginProcess');

$routes->group('', ['filter' => 'userFilter'], function ($routes) {
    $routes->get('/pesan', 'User\Pages::pesan');
    $routes->get('/profil', 'User\Pages::profil');
    $routes->get('/edit', 'User\Pages::edit');
    $routes->get('/transaksi', 'User\Pages::transaksi');
    $routes->get('/pembayaran/(:any)', 'User\Transaksi::pembayaran/$1');
});

$routes->post('transaksi/save', 'User\Transaksi::save');
$routes->post('/transaksi/update/(:num)', 'User\Transaksi::update/$1');
$routes->post('penyewa/update/(:num)', 'User\Penyewa::update/$1');
$routes->get('/logout', 'User\Auth::logout');

$routes->get('admin/login', 'Admin\Auth::index');
$routes->post('admin/auth/loginProcess', 'Admin\Auth::loginProcess');
$routes->get('admin/auth/logout', 'Admin\Auth::logout');
$routes->group('admin', ['filter' => 'adminFilter'], function ($routes) {
    $routes->get('/', 'Admin\Pages::index');
    $routes->get('profil', 'Admin\Pages::profil');

    $routes->group('admin', function ($routes) {
        $routes->get('/', 'Admin\Admin::index');
        $routes->post('/', 'Admin\Admin::index');
        $routes->get('tambah', 'Admin\Admin::tambah');
        $routes->post('save', 'Admin\Admin::save');
        $routes->get('ubah/(:num)', 'Admin\Admin::ubah/$1');
        $routes->post('update/(:num)', 'Admin\Admin::update/$1');
        $routes->delete('(:num)', 'Admin\Admin::delete/$1');
        $routes->get('(:num)', 'Admin\Admin::detail/$1');
    });

    $routes->group('kamar', function ($routes) {
        $routes->get('/', 'Admin\Kamar::index');
        $routes->post('/', 'Admin\Kamar::index');
        $routes->get('tambah', 'Admin\Kamar::tambah');
        $routes->post('save', 'Admin\Kamar::save');
        $routes->get('ubah/(:any)', 'Admin\Kamar::ubah/$1');
        $routes->post('update/(:num)', 'Admin\Kamar::update/$1');
        $routes->delete('(:num)', 'Admin\Kamar::delete/$1');
        $routes->get('(:any)', 'Admin\Kamar::detail/$1');
    });

    $routes->group('penyewa', function ($routes) {
        $routes->get('/', 'Admin\Penyewa::index');
        $routes->post('/', 'Admin\Penyewa::index');
        $routes->get('(:num)', 'Admin\Penyewa::detail/$1');
    });

    $routes->group('transaksi', function ($routes) {
        $routes->get('/', 'Admin\Transaksi::index');
        $routes->post('/', 'Admin\Transaksi::index');
        $routes->post('update/(:num)', 'Admin\Transaksi::update/$1');
        $routes->get('(:any)', 'Admin\Transaksi::detail/$1');
    });
});
