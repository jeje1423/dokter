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

// Dispatch Router
$router->dispatch();
