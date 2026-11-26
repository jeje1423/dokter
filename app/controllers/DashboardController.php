<?php
/**
 * DashboardController (Layout Utama & Statistik Dashboard Admin & Dokter)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../models/Pasien.php';
require_once __DIR__ . '/../models/Dokter.php';
require_once __DIR__ . '/../models/Kunjungan.php';
require_once __DIR__ . '/../models/RekamMedis.php';

class DashboardController extends Controller {
    private Pasien $pasienModel;
    private Dokter $dokterModel;
    private Kunjungan $kunjunganModel;
    private RekamMedis $rekamMedisModel;

    public function __construct() {
        $this->pasienModel = new Pasien();
        $this->dokterModel = new Dokter();
        $this->kunjunganModel = new Kunjungan();
        $this->rekamMedisModel = new RekamMedis();
    }

    public function admin(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $totalPasien = $this->pasienModel->countAll();
        $totalDokter = $this->dokterModel->countAll();
        $totalKunjungan = $this->kunjunganModel->countAll();
        $totalRekamMedis = $this->rekamMedisModel->countAll();
        $latestKunjungan = $this->kunjunganModel->getLatest(5);

        $this->view('dashboard/admin', [
            'title' => 'Dashboard Admin - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'totalPasien' => $totalPasien,
            'totalDokter' => $totalDokter,
            'totalKunjungan' => $totalKunjungan,
            'totalRekamMedis' => $totalRekamMedis,
            'latestKunjungan' => $latestKunjungan
        ]);
    }

    public function dokter(): void {
        $requiredRole = 'dokter';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $user = Auth::user();
        $dokterId = $user['dokter_id'] ?? 0;

        $waitingList = $this->kunjunganModel->getWaitingList();
        $totalPemeriksaan = $this->rekamMedisModel->countByDokter($dokterId);
        $latestRm = $this->rekamMedisModel->getLatestByDokter($dokterId, 5);

        $this->view('dashboard/dokter', [
            'title' => 'Dashboard Dokter - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => $user,
            'waitingList' => $waitingList,
            'totalPemeriksaan' => $totalPemeriksaan,
            'latestRm' => $latestRm
        ]);
    }
}
