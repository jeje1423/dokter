<?php
/**
 * DashboardController (Placeholder Dashboard Admin & Dokter)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

class DashboardController extends Controller {
    public function admin(): void {
        // Terapkan Middleware Auth & Role Admin
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $this->view('dashboard/admin', [
            'title' => 'Dashboard Admin - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user()
        ]);
    }

    public function dokter(): void {
        // Terapkan Middleware Auth & Role Dokter
        $requiredRole = 'dokter';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $this->view('dashboard/dokter', [
            'title' => 'Dashboard Dokter - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user()
        ]);
    }
}
