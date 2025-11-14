<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');

// Rute untuk Autentikasi
$routes->get('login', 'Auth::login'); 
$routes->post('login', 'Auth::attemptLogin'); 
$routes->get('logout', 'Auth::logout');


$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Rute untuk manajemen paket
    $routes->resource('paket', ['controller' => 'Admin\Paket']);
    // Rute untuk manajemen klien
    $routes->resource('klien', ['controller' => 'Admin\Klien', 'except' => 'show']);
    $routes->get('klien/import', 'Admin\Klien::import');
    $routes->get('klien/download-template', 'Admin\Klien::downloadTemplate');
    $routes->post('klien/process-import', 'Admin\Klien::processImport');
    // Rute untuk manajemen tagihan
    $routes->get('tagihan', 'Admin\Tagihan::index');
    $routes->post('tagihan/generate', 'Admin\Tagihan::generate');
    $routes->get('tagihan/export/(:any)', 'Admin\Tagihan::exportPdf/$1');
    $routes->post('tagihan/generate-manual', 'Admin\Tagihan::generateManual');
    // Rute untuk manajemen voucher
     $routes->get('voucher', 'Admin\Voucher::index');
    $routes->get('voucher/generate', 'Admin\Voucher::generatePdf');
    // Rute untuk manajemen laporan
    $routes->get('laporan/pembayaran', 'Admin\Laporan::pembayaran');
    $routes->get('laporan/petugas', 'Admin\Laporan::petugas');
    // Rute untuk manajemen akun
    $routes->resource('akun', ['controller' => 'Admin\Akun', 'except' => 'show']);
    // Rute untuk pengaturan
    $routes->get('log', 'Admin\Log::index');
    
});


$routes->group('petugas', ['filter' => 'auth:petugas'], function($routes) {
    // Rute utama akan diarahkan ke scanner
    $routes->get('/', 'Petugas\Scanner::index');
    $routes->get('scan', 'Petugas\Scanner::index');
    
    // Endpoint API untuk scanner
    $routes->get('scanner/detail/(:num)', 'Petugas\Scanner::getDetailTagihan/$1');
    $routes->post('scanner/konfirmasi', 'Petugas\Scanner::konfirmasiPembayaran');
    // Rute untuk laporan pendapatan petugas
    $routes->get('laporan', 'Petugas\Laporan::index');
});