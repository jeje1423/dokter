<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Dokter.php';

class UserController extends Controller {
    private User $userModel;
    private Dokter $dokterModel;

    public function __construct() {
        $this->userModel = new User();
        $this->dokterModel = new Dokter();
    }

    public function index(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $this->view('users/index', [
            'title' => 'Manajemen User - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'userList' => $this->userModel->getAll()
        ]);
    }

    public function create(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $this->view('users/form', [
            'title' => 'Tambah User - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'userData' => null,
            'dokterList' => $this->dokterModel->getAll()
        ]);
    }

    public function store(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';
        $this->requirePostWithCsrf();

        $data = $this->formData(true);
        if ($data === null) {
            $this->redirect('users/create');
        }

        if ($this->userModel->findByUsername($data['username'])) {
            Helper::setFlash('error', 'Username sudah digunakan oleh akun lain.');
            $this->redirect('users/create');
        }

        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        if ($this->userModel->create($data)) {
            Helper::setFlash('success', 'Akun pengguna berhasil ditambahkan.');
        } else {
            Helper::setFlash('error', 'Gagal menyimpan akun pengguna.');
        }
        $this->redirect('users');
    }

    public function edit(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $id = (int)($_GET['id'] ?? 0);
        $userData = $this->userModel->findById($id);
        if (!$userData) {
            Helper::setFlash('error', 'Data pengguna tidak ditemukan.');
            $this->redirect('users');
        }

        $this->view('users/form', [
            'title' => 'Ubah User - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'userData' => $userData,
            'dokterList' => $this->dokterModel->getAll()
        ]);
    }

    public function update(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';
        $this->requirePostWithCsrf();

        $id = (int)($_POST['id'] ?? 0);
        $current = $this->userModel->findById($id);
        if (!$current) {
            Helper::setFlash('error', 'Data pengguna tidak ditemukan.');
            $this->redirect('users');
        }

        if ($id === (int)(Auth::user()['id'] ?? 0) && trim($_POST['status'] ?? '') === 'nonaktif') {
            Helper::setFlash('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
            $this->redirect('users/edit?id=' . $id);
        }

        $data = $this->formData(false);
        if ($data === null) {
            $this->redirect('users/edit?id=' . $id);
        }

        $existing = $this->userModel->findByUsername($data['username']);
        if ($existing && (int)$existing['id'] !== $id) {
            Helper::setFlash('error', 'Username sudah digunakan oleh akun lain.');
            $this->redirect('users/edit?id=' . $id);
        }

        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        if ($this->userModel->update($id, $data)) {
            Helper::setFlash('success', 'Akun pengguna berhasil diperbarui.');
        } else {
            Helper::setFlash('error', 'Gagal memperbarui akun pengguna.');
        }
        $this->redirect('users');
    }

    private function formData(bool $requirePassword): ?array {
        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $roleInput = trim($_POST['role'] ?? '');
        $statusInput = trim($_POST['status'] ?? 'aktif');
        $dokterId = trim($_POST['dokter_id'] ?? '');

        if ($nama === '' || $username === '' || ($requirePassword && $password === '')) {
            Helper::setFlash('error', 'Nama, username, dan password wajib diisi.');
            return null;
        }

        if (!in_array($roleInput, ['admin', 'dokter'], true)) {
            Helper::setFlash('error', 'Role tidak valid.');
            return null;
        }

        if ($roleInput === 'dokter' && $dokterId === '') {
            Helper::setFlash('error', 'Akun dokter harus dihubungkan dengan data dokter.');
            return null;
        }

        return [
            'nama' => $nama,
            'username' => $username,
            'password' => $password,
            'role' => $roleInput,
            'status' => in_array($statusInput, ['aktif', 'nonaktif'], true) ? $statusInput : 'aktif',
            'dokter_id' => $dokterId !== '' ? (int)$dokterId : null
        ];
    }
}
