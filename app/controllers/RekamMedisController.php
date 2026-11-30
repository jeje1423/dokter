<?php
/**
 * RekamMedisController (Manajemen Pemeriksaan & Rekam Medis oleh Dokter)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../models/RekamMedis.php';
require_once __DIR__ . '/../models/Kunjungan.php';
require_once __DIR__ . '/../models/Tindakan.php';

class RekamMedisController extends Controller {
    private RekamMedis $rmModel;
    private Kunjungan $kunjunganModel;
    private Tindakan $tindakanModel;

    public function __construct() {
        $this->rmModel = new RekamMedis();
        $this->kunjunganModel = new Kunjungan();
        $this->tindakanModel = new Tindakan();
    }

    public function adminIndex(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $this->view('rekam_medis/admin_index', [
            'title' => 'Data Rekam Medis - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'rekamMedisList' => $this->rmModel->getAllWithPasien()
        ]);
    }

    public function index(): void {
        $requiredRole = 'dokter';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $waitingList = $this->kunjunganModel->getWaitingList();
        $user = Auth::user();
        $completedList = $this->rmModel->getLatestByDokter($user['dokter_id'] ?? 0, 20);

        $this->view('rekam_medis/index', [
            'title' => 'Daftar Kunjungan & Pemeriksaan - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => $user,
            'waitingList' => $waitingList,
            'completedList' => $completedList
        ]);
    }

    public function create(): void {
        $requiredRole = 'dokter';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $kunjunganId = (int)($_GET['kunjungan_id'] ?? 0);
        $kunjungan = $this->kunjunganModel->findById($kunjunganId);

        if (!$kunjungan) {
            Helper::setFlash('error', 'Data kunjungan tidak ditemukan.');
            $this->redirect('dokter/rekam-medis');
        }

        if ($this->rmModel->findByKunjunganId($kunjunganId)) {
            Helper::setFlash('error', 'Kunjungan ini sudah memiliki rekam medis utama.');
            $this->redirect('dokter/rekam-medis');
        }

        $patientHistory = $this->rmModel->getPatientHistory($kunjungan['pasien_id']);
        $tindakanList = $this->tindakanModel->getAllActive();

        $this->view('rekam_medis/create', [
            'title' => 'Form Pemeriksaan Rekam Medis - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'kunjungan' => $kunjungan,
            'patientHistory' => $patientHistory,
            'tindakanList' => $tindakanList
        ]);
    }

    public function store(): void {
        $requiredRole = 'dokter';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';
        $this->requirePostWithCsrf();

        $user = Auth::user();
        $dokterId = (int)($user['dokter_id'] ?? 0);
        $kunjunganId = (int)($_POST['kunjungan_id'] ?? 0);
        $pasienId = (int)($_POST['pasien_id'] ?? 0);

        $riwayatPenyakit = trim($_POST['riwayat_penyakit'] ?? '');
        $hasilPemeriksaan = trim($_POST['hasil_pemeriksaan'] ?? '');
        $diagnosis = trim($_POST['diagnosis'] ?? '');
        $catatanDokter = trim($_POST['catatan_dokter'] ?? '');
        $tindakanIds = $_POST['tindakan_ids'] ?? [];
        if (!is_array($tindakanIds)) {
            $tindakanIds = [];
        }

        if ($kunjunganId <= 0 || $pasienId <= 0 || empty($hasilPemeriksaan) || empty($diagnosis)) {
            Helper::setFlash('error', 'Hasil pemeriksaan dan diagnosis wajib diisi.');
            $this->redirect('dokter/rekam-medis/create?kunjungan_id=' . $kunjunganId);
        }

        if ($dokterId <= 0) {
            Helper::setFlash('error', 'Akun dokter tidak terhubung dengan data dokter yang valid.');
            $this->redirect('dokter/rekam-medis');
        }

        $kunjungan = $this->kunjunganModel->findById($kunjunganId);
        if (!$kunjungan || (int)$kunjungan['pasien_id'] !== $pasienId) {
            Helper::setFlash('error', 'Kunjungan atau data pasien tidak valid.');
            $this->redirect('dokter/rekam-medis');
        }

        if ($kunjungan['status'] === 'selesai' || $this->rmModel->findByKunjunganId($kunjunganId)) {
            Helper::setFlash('error', 'Kunjungan ini sudah memiliki rekam medis utama.');
            $this->redirect('dokter/rekam-medis');
        }

        $validTindakanIds = array_map('intval', array_column($this->tindakanModel->getAllActive(), 'id'));
        $tindakanIds = array_values(array_unique(array_filter(
            array_map('intval', $tindakanIds),
            static fn(int $id): bool => in_array($id, $validTindakanIds, true)
        )));

        $rmData = [
            'kunjungan_id' => $kunjunganId,
            'pasien_id' => $pasienId,
            'dokter_id' => $dokterId,
            'riwayat_penyakit' => $riwayatPenyakit,
            'hasil_pemeriksaan' => $hasilPemeriksaan,
            'diagnosis' => $diagnosis,
            'catatan_dokter' => $catatanDokter
        ];

        if ($this->rmModel->createWithTransaction($rmData, $tindakanIds)) {
            Helper::setFlash('success', 'Rekam medis berhasil disimpan dan status kunjungan menjadi selesai.');
            $this->redirect('dokter/rekam-medis');
        } else {
            Helper::setFlash('error', 'Gagal menyimpan rekam medis.');
            $this->redirect('dokter/rekam-medis/create?kunjungan_id=' . $kunjunganId);
        }
    }

    public function detail(): void {
        require_once __DIR__ . '/../middleware/auth.php';

        $user = Auth::user();
        $id = (int)($_GET['id'] ?? 0);
        $stmt = Database::getInstance()->getConnection()->prepare("
            SELECT rm.*, d.nama_dokter, d.spesialisasi, p.nama AS nama_pasien, p.no_rm, p.jenis_kelamin, p.alamat, p.tanggal_lahir, k.tanggal_kunjungan, k.keluhan_awal 
            FROM rekam_medis rm 
            JOIN dokter d ON rm.dokter_id = d.id 
            JOIN pasien p ON rm.pasien_id = p.id 
            JOIN kunjungan k ON rm.kunjungan_id = k.id 
            WHERE rm.id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $rmDetail = $stmt->fetch();

        if (!$rmDetail) {
            Helper::setFlash('error', 'Rekam medis tidak ditemukan.');
            $this->redirect(Auth::isAdmin() ? 'rekam-medis' : 'dokter/rekam-medis');
        }

        if (!Auth::isAdmin() && (int)($user['dokter_id'] ?? 0) !== (int)$rmDetail['dokter_id']) {
            http_response_code(403);
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }

        $detailTindakan = $this->rmModel->getDetailTindakan($id);

        $this->view('rekam_medis/detail', [
            'title' => 'Detail Rekam Medis - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'rm' => $rmDetail,
            'detailTindakan' => $detailTindakan
        ]);
    }
}
