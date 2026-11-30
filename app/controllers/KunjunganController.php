<?php
/**
 * KunjunganController (Manajemen Kunjungan Pasien)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../models/Kunjungan.php';
require_once __DIR__ . '/../models/Pasien.php';

class KunjunganController extends Controller {
    private Kunjungan $kunjunganModel;
    private Pasien $pasienModel;

    public function __construct() {
        $this->kunjunganModel = new Kunjungan();
        $this->pasienModel = new Pasien();
    }

    public function index(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $kunjunganList = $this->kunjunganModel->getAllWithPasien();

        $this->view('kunjungan/index', [
            'title' => 'Data Kunjungan Pasien - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'kunjunganList' => $kunjunganList
        ]);
    }

    public function create(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        // Ambil seluruh daftar pasien untuk dipilih
        $pasienList = $this->pasienModel->paginate(1000, 0, '');

        $this->view('kunjungan/create', [
            'title' => 'Tambah Kunjungan Pasien - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'pasienList' => $pasienList
        ]);
    }

    public function store(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';
        $this->requirePostWithCsrf();

        $pasien_id = (int)($_POST['pasien_id'] ?? 0);
        $tanggalInput = trim($_POST['tanggal_kunjungan'] ?? '');
        $tanggal = DateTime::createFromFormat('Y-m-d\TH:i', $tanggalInput);
        if ($tanggal !== false) {
            $tanggal_kunjungan = $tanggal->format('Y-m-d H:i:s');
        } elseif ($tanggalInput !== '') {
            $tanggal = DateTime::createFromFormat('Y-m-d H:i:s', $tanggalInput);
            $tanggal_kunjungan = $tanggal !== false ? $tanggal->format('Y-m-d H:i:s') : date('Y-m-d H:i:s');
        } else {
            $tanggal_kunjungan = date('Y-m-d H:i:s');
        }
        $keluhan_awal = trim($_POST['keluhan_awal'] ?? '');
        $user = Auth::user();

        if ($pasien_id <= 0) {
            Helper::setFlash('error', 'Silakan pilih pasien yang terdaftar.');
            $this->redirect('kunjungan/create');
        }

        // Validasi keberadaan pasien
        if (!$this->pasienModel->findById($pasien_id)) {
            Helper::setFlash('error', 'Data pasien tidak valid.');
            $this->redirect('kunjungan/create');
        }

        $data = [
            'pasien_id' => $pasien_id,
            'tanggal_kunjungan' => $tanggal_kunjungan,
            'keluhan_awal' => $keluhan_awal,
            'created_by' => $user['id']
        ];

        if ($this->kunjunganModel->create($data)) {
            Helper::setFlash('success', 'Kunjungan pasien berhasil dicatat.');
            $this->redirect('kunjungan');
        } else {
            Helper::setFlash('error', 'Gagal mencatat kunjungan pasien.');
            $this->redirect('kunjungan/create');
        }
    }

    public function dokterIndex(): void {
        $requiredRole = 'dokter';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $this->view('kunjungan/dokter', [
            'title' => 'Daftar Kunjungan - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'waitingList' => $this->kunjunganModel->getWaitingList()
        ]);
    }

    public function detail(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $id = (int)($_GET['id'] ?? 0);
        $kunjungan = $this->kunjunganModel->findById($id);

        if (!$kunjungan) {
            Helper::setFlash('error', 'Data kunjungan tidak ditemukan.');
            $this->redirect('kunjungan');
        }

        $this->view('kunjungan/detail', [
            'title' => 'Detail Kunjungan - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'kunjungan' => $kunjungan
        ]);
    }
}
