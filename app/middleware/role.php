<?php
/**
 * Middleware: Cek Role Pengguna (Admin / Dokter)
 * Digunakan dengan menyertakan variabel $requiredRole sebelum require middleware ini
 */
require_once __DIR__ . '/../core/Auth.php';

$currentRole = Auth::role();
if (isset($requiredRole) && $currentRole !== $requiredRole) {
    http_response_code(403);
    require_once __DIR__ . '/../views/errors/403.php';
    exit;
}
