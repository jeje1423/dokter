<?php
/**
 * Main Entry Point Aplikasi
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../app/config/app.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Helper.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Router.php';

// Inisialisasi Session
Auth::init();

// Inisialisasi Router
$router = new Router();

// ==========================================
// DAFTAR RUTE (ROUTES)
// ==========================================

// Halaman utama / Login
$router->add('GET', '', 'AuthController', 'loginForm');
$router->add('GET', 'login', 'AuthController', 'loginForm');
$router->add('POST', 'login', 'AuthController', 'login');
$router->add('GET', 'logout', 'AuthController', 'logout');

// Dashboard berdasarkan role
$router->add('GET', 'dashboard/admin', 'DashboardController', 'admin');
$router->add('GET', 'dashboard/dokter', 'DashboardController', 'dokter');

// Modul Pasien (Admin)
$router->add('GET', 'pasien', 'PasienController', 'index');
$router->add('GET', 'pasien/create', 'PasienController', 'create');
$router->add('POST', 'pasien/store', 'PasienController', 'store');
$router->add('GET', 'pasien/edit', 'PasienController', 'edit');
$router->add('POST', 'pasien/update', 'PasienController', 'update');
$router->add('GET', 'pasien/detail', 'PasienController', 'detail');

// Modul Dokter (Admin)
$router->add('GET', 'dokter', 'DokterController', 'index');
$router->add('GET', 'dokter/create', 'DokterController', 'create');
$router->add('POST', 'dokter/store', 'DokterController', 'store');
$router->add('GET', 'dokter/edit', 'DokterController', 'edit');
$router->add('POST', 'dokter/update', 'DokterController', 'update');
$router->add('GET', 'dokter/detail', 'DokterController', 'detail');

// Modul Kunjungan (Admin)
$router->add('GET', 'kunjungan', 'KunjunganController', 'index');
$router->add('GET', 'kunjungan/create', 'KunjunganController', 'create');
$router->add('POST', 'kunjungan/store', 'KunjunganController', 'store');
$router->add('GET', 'kunjungan/detail', 'KunjunganController', 'detail');




// Dispatch Router
$router->dispatch();
