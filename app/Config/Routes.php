<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/attemptLogin', 'Auth::attemptLogin');
$routes->get('auth/logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    
    // Admin only
    $routes->group('', ['filter' => 'auth:admin'], function ($routes) {
        $routes->get('instansi', 'Instansi::index');
        $routes->post('instansi/save', 'Instansi::save');
        $routes->resource('user');
        $routes->resource('jadwal');
        $routes->get('siswa/import', 'Siswa::import');
        $routes->post('siswa/do_import', 'Siswa::do_import');
        $routes->resource('siswa');
        $routes->get('nilai/import', 'Nilai::import');
        $routes->post('nilai/do_import', 'Nilai::do_import');
        $routes->get('laporan', 'Laporan::index');
        $routes->get('laporan/export', 'Laporan::export');
        
        // Fitur Cetak
        $routes->get('cetak/kartu/(:any)', 'Cetak::kartu/$1');
        $routes->get('cetak/daftar_hadir/(:any)', 'Cetak::daftar_hadir/$1');
        $routes->get('cetak/berita_acara', 'Cetak::berita_acara');
    });

    // Guru and Admin
    $routes->group('', ['filter' => 'auth:admin,guru'], function ($routes) {
        $routes->get('nilai', 'Nilai::index');
    });

    // Siswa only
    $routes->group('', ['filter' => 'auth:siswa'], function ($routes) {
        $routes->get('nilai/saya', 'Nilai::saya');
    });
});
