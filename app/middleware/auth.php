<?php
/**
 * Middleware: Cek Login
 */
require_once __DIR__ . '/../core/Auth.php';

if (!Auth::check()) {
    $config = require __DIR__ . '/../config/app.php';
    header("Location: {$config['base_url']}/login");
    exit;
}
