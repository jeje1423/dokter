<?php
/**
 * LaporanController (Manajemen Laporan & Cetak)
 */

class LaporanController extends Controller {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index(): void {
        $this->checkAccess();
        $this->view('laporan/index', ['title' => 'Laporan Klinik Gigi']);
    }

    public function rekamMedis(): void {
        $this->checkAccess();
        $start = $this->normalizeDate($_GET['start'] ?? '', date('Y-m-01'));
        $end = $this->normalizeDate($_GET['end'] ?? '', date('Y-m-t'));

        $sql = "SELECT rm.*, p.nama AS nama_pasien, p.no_rm, d.nama_dokter 
                FROM rekam_medis rm
                JOIN pasien p ON rm.pasien_id = p.id
                JOIN dokter d ON rm.dokter_id = d.id
                WHERE DATE(rm.created_at) BETWEEN :start AND :end
                ORDER BY rm.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['start' => $start, 'end' => $end]);
        $data = $stmt->fetchAll();

        $this->view('laporan/rekam_medis', [
            'title' => 'Laporan Rekam Medis',
            'data' => $data,
            'start' => $start,
            'end' => $end
        ]);
    }

    public function kunjungan(): void {
        $this->checkAccess();
        $start = $this->normalizeDate($_GET['start'] ?? '', date('Y-m-01'));
        $end = $this->normalizeDate($_GET['end'] ?? '', date('Y-m-t'));

        $stmt = $this->db->prepare("
            SELECT k.*, p.nama AS nama_pasien, p.no_rm, u.nama AS nama_admin
            FROM kunjungan k
            JOIN pasien p ON k.pasien_id = p.id
            JOIN users u ON k.created_by = u.id
            WHERE DATE(k.tanggal_kunjungan) BETWEEN :start AND :end
            ORDER BY k.tanggal_kunjungan DESC
        ");
        $stmt->execute(['start' => $start, 'end' => $end]);

        $this->view('laporan/kunjungan', [
            'title' => 'Laporan Kunjungan',
            'data' => $stmt->fetchAll(),
            'start' => $start,
            'end' => $end
        ]);
    }

    private function normalizeDate(string $value, string $default): string {
        $date = DateTime::createFromFormat('Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value ? $value : $default;
    }

    private function checkAccess(): void {
        require_once __DIR__ . '/../middleware/auth.php';
        if (!Auth::isAdmin()) {
            http_response_code(403);
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }
}