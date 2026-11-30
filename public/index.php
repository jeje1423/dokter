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

Auth::init();

$router = new Router();

// ==========================================
// DAFTAR RUTE (ROUTES)
// ==========================================

$router->add('GET', '', 'HomeController', 'index');
$router->add('GET', 'login', 'AuthController', 'loginForm');
$router->add('POST', 'login', 'AuthController', 'login');
$router->add('GET', 'logout', 'AuthController', 'logoutForm', ['auth']);
$router->add('POST', 'logout', 'AuthController', 'logout', ['auth']);

$router->add('GET', 'dashboard/admin', 'DashboardController', 'admin', ['auth', 'role:admin']);
$router->add('GET', 'dashboard/dokter', 'DashboardController', 'dokter', ['auth', 'role:dokter']);

$router->add('GET', 'pasien', 'PasienController', 'index', ['auth', 'role:admin']);
$router->add('GET', 'pasien/create', 'PasienController', 'create', ['auth', 'role:admin']);
$router->add('POST', 'pasien/store', 'PasienController', 'store', ['auth', 'role:admin']);
$router->add('GET', 'pasien/edit', 'PasienController', 'edit', ['auth', 'role:admin']);
$router->add('POST', 'pasien/update', 'PasienController', 'update', ['auth', 'role:admin']);
$router->add('GET', 'pasien/detail', 'PasienController', 'detail', ['auth', 'role:admin']);

$router->add('GET', 'dokter', 'DokterController', 'index', ['auth', 'role:admin']);
$router->add('GET', 'dokter/create', 'DokterController', 'create', ['auth', 'role:admin']);
$router->add('POST', 'dokter/store', 'DokterController', 'store', ['auth', 'role:admin']);
$router->add('GET', 'dokter/edit', 'DokterController', 'edit', ['auth', 'role:admin']);
$router->add('POST', 'dokter/update', 'DokterController', 'update', ['auth', 'role:admin']);
$router->add('GET', 'dokter/detail', 'DokterController', 'detail', ['auth', 'role:admin']);

$router->add('GET', 'kunjungan', 'KunjunganController', 'index', ['auth', 'role:admin']);
$router->add('GET', 'kunjungan/create', 'KunjunganController', 'create', ['auth', 'role:admin']);
$router->add('POST', 'kunjungan/store', 'KunjunganController', 'store', ['auth', 'role:admin']);
$router->add('GET', 'kunjungan/detail', 'KunjunganController', 'detail', ['auth', 'role:admin']);
$router->add('GET', 'dokter/kunjungan', 'KunjunganController', 'dokterIndex', ['auth', 'role:dokter']);

$router->add('GET', 'rekam-medis', 'RekamMedisController', 'adminIndex', ['auth', 'role:admin']);
$router->add('GET', 'rekam-medis/detail', 'RekamMedisController', 'detail', ['auth']);
$router->add('GET', 'dokter/rekam-medis', 'RekamMedisController', 'index', ['auth', 'role:dokter']);
$router->add('GET', 'dokter/rekam-medis/create', 'RekamMedisController', 'create', ['auth', 'role:dokter']);
$router->add('POST', 'dokter/rekam-medis/store', 'RekamMedisController', 'store', ['auth', 'role:dokter']);

$router->add('GET', 'tindakan', 'TindakanController', 'index', ['auth', 'role:admin']);
$router->add('GET', 'tindakan/create', 'TindakanController', 'create', ['auth', 'role:admin']);
$router->add('POST', 'tindakan/store', 'TindakanController', 'store', ['auth', 'role:admin']);
$router->add('GET', 'tindakan/edit', 'TindakanController', 'edit', ['auth', 'role:admin']);
$router->add('POST', 'tindakan/update', 'TindakanController', 'update', ['auth', 'role:admin']);

$router->add('GET', 'users', 'UserController', 'index', ['auth', 'role:admin']);
$router->add('GET', 'users/create', 'UserController', 'create', ['auth', 'role:admin']);
$router->add('POST', 'users/store', 'UserController', 'store', ['auth', 'role:admin']);
$router->add('GET', 'users/edit', 'UserController', 'edit', ['auth', 'role:admin']);
$router->add('POST', 'users/update', 'UserController', 'update', ['auth', 'role:admin']);

$router->add('GET', 'laporan', 'LaporanController', 'index', ['auth', 'role:admin']);
$router->add('GET', 'laporan/rekam-medis', 'LaporanController', 'rekamMedis', ['auth', 'role:admin']);
$router->add('GET', 'laporan/kunjungan', 'LaporanController', 'kunjungan', ['auth', 'role:admin']);

$router->dispatch();
