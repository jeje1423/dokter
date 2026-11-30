<?php
/**
 * PasienController (Part 1: Index, Create, Store)
 */

require_once __DIR__ . '/../models/Pasien.php';

class PasienControllerPart1 extends Controller {
    private Pasien $pasienModel;

    public function __construct() {
        $this->pasienModel = new Pasien();
    }

    public function index(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $totalData = $this->pasienModel->countAll($search);
        $totalPages = ceil($totalData / $limit);
        $pasienList = $this->pasienModel->paginate($limit, $offset, $search);

        $this->view('pasien/index', [
            'title' => 'Data Pasien - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'pasienList' => $pasienList,
            'search' => $search,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalData' => $totalData
        ]);
    }

    public function create(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $this->view('pasien/create', [
            'title' => 'Tambah Pasien Baru - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'autoNoRM' => Helper::generateNoRM()
        ]);
    }

    public function store(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('pasien');
        }

        $no_rm = trim($_POST['no_rm'] ?? '');
        $nik = trim($_POST['nik'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
        $tempat_lahir = trim($_POST['tempat_lahir'] ?? '');
        $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');

        if (empty($no_rm) || empty($nama) || empty($jenis_kelamin) || empty($alamat)) {
            Helper::setFlash('error', 'Nomor RM, Nama Lengkap, Jenis Kelamin, dan Alamat wajib diisi.');
            $this->redirect('pasien/create');
        }

        if ($this->pasienModel->findByNoRM($no_rm)) {
            Helper::setFlash('error', 'Nomor Rekam Medis sudah terdaftar dalam sistem.');
            $this->redirect('pasien/create');
        }

        $data = [
            'no_rm' => $no_rm,
            'nik' => $nik,
            'nama' => $nama,
            'jenis_kelamin' => $jenis_kelamin,
            'tempat_lahir' => $tempat_lahir,
            'tanggal_lahir' => $tanggal_lahir,
            'alamat' => $alamat,
            'no_hp' => $no_hp
        ];

        if ($this->pasienModel->create($data)) {
            Helper::setFlash('success', 'Data pasien berhasil ditambahkan.');
            $this->redirect('pasien');
        } else {
            Helper::setFlash('error', 'Gagal menyimpan data pasien.');
            $this->redirect('pasien/create');
        }
    }
}
