<?php
/**
 * DokterController (Part 1: Index, Create, Store)
 */
require_once __DIR__ . '/../models/Dokter.php';
require_once __DIR__ . '/../models/User.php';

class DokterController extends Controller {
    private Dokter $dokterModel;
    private User $userModel;

    public function __construct() {
        $this->dokterModel = new Dokter();
        $this->userModel = new User();
    }

    public function index(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $dokterList = $this->dokterModel->getAll();

        $this->view('dokter/index', [
            'title' => 'Data Dokter - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'dokterList' => $dokterList
        ]);
    }

    public function create(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $this->view('dokter/create', [
            'title' => 'Tambah Dokter Baru - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user()
        ]);
    }

    public function store(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';
        $this->requirePostWithCsrf();

        $nama_dokter = trim($_POST['nama_dokter'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $spesialisasi = trim($_POST['spesialisasi'] ?? '');
        $statusInput = trim($_POST['status'] ?? 'aktif');
        $status = in_array($statusInput, ['aktif', 'nonaktif'], true) ? $statusInput : 'aktif';
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($nama_dokter) || empty($username) || empty($password)) {
            Helper::setFlash('error', 'Nama Dokter, Username, dan Password wajib diisi.');
            $this->redirect('dokter/create');
        }

        if ($this->userModel->findByUsername($username)) {
            Helper::setFlash('error', 'Username sudah digunakan oleh akun lain.');
            $this->redirect('dokter/create');
        }

        $dokterData = compact('nama_dokter', 'no_hp', 'spesialisasi', 'status');
        $userData = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_BCRYPT)
        ];

        if ($this->dokterModel->createWithUser($dokterData, $userData)) {
            Helper::setFlash('success', 'Data dokter dan akun login berhasil ditambahkan.');
            $this->redirect('dokter');
        } else {
            Helper::setFlash('error', 'Gagal menyimpan data dokter.');
            $this->redirect('dokter/create');
        }
    }

    public function edit(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $id = (int)($_GET['id'] ?? 0);
        $dokter = $this->dokterModel->findById($id);

        if (!$dokter) {
            Helper::setFlash('error', 'Data dokter tidak ditemukan.');
            $this->redirect('dokter');
        }

        $this->view('dokter/edit', [
            'title' => 'Ubah Data Dokter - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'dokter' => $dokter
        ]);
    }

    public function update(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';
        $this->requirePostWithCsrf();

        $id = (int)($_POST['id'] ?? 0);
        $dokter = $this->dokterModel->findById($id);

        if (!$dokter) {
            Helper::setFlash('error', 'Data dokter tidak ditemukan.');
            $this->redirect('dokter');
        }

        $nama_dokter = trim($_POST['nama_dokter'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $spesialisasi = trim($_POST['spesialisasi'] ?? '');
        $statusInput = trim($_POST['status'] ?? 'aktif');
        $status = in_array($statusInput, ['aktif', 'nonaktif'], true) ? $statusInput : 'aktif';
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($nama_dokter) || empty($username)) {
            Helper::setFlash('error', 'Nama Dokter dan Username wajib diisi.');
            $this->redirect('dokter/edit?id=' . $id);
        }

        $existingUser = $this->userModel->findByUsername($username);
        if ($existingUser && $existingUser['dokter_id'] != $id) {
            Helper::setFlash('error', 'Username sudah digunakan oleh akun lain.');
            $this->redirect('dokter/edit?id=' . $id);
        }

        $dokterData = compact('nama_dokter', 'no_hp', 'spesialisasi', 'status');
        $userData = [
            'username' => $username,
            'password' => !empty($password) ? password_hash($password, PASSWORD_BCRYPT) : ''
        ];

        if ($this->dokterModel->updateWithUser($id, $dokterData, $userData)) {
            Helper::setFlash('success', 'Data dokter berhasil diperbarui.');
            $this->redirect('dokter');
        } else {
            Helper::setFlash('error', 'Gagal memperbarui data dokter.');
            $this->redirect('dokter/edit?id=' . $id);
        }
    }

    public function detail(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $id = (int)($_GET['id'] ?? 0);
        $dokter = $this->dokterModel->findById($id);

        if (!$dokter) {
            Helper::setFlash('error', 'Data dokter tidak ditemukan.');
            $this->redirect('dokter');
        }

        $riwayat = $this->dokterModel->getRiwayatPemeriksaan($id);

        $this->view('dokter/detail', [
            'title' => 'Detail Dokter - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'dokter' => $dokter,
            'riwayat' => $riwayat
        ]);
    }
}
