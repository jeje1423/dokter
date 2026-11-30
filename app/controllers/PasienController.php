<?php
/**
 * PasienController (Part A: Index, Create, Store)
 */
require_once __DIR__ . '/../models/Pasien.php';

class PasienController extends Controller {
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

        $autoNoRM = Helper::generateNoRM();
        while ($this->pasienModel->findByNoRM($autoNoRM)) {
            $autoNoRM = Helper::generateNoRM();
        }

        $this->view('pasien/create', [
            'title' => 'Tambah Pasien Baru - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'autoNoRM' => $autoNoRM
        ]);
    }

    public function store(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';
        $this->requirePostWithCsrf();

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
            Helper::setFlash('error', 'Nomor Rekam Medis sudah terdaftar.');
            $this->redirect('pasien/create');
        }

        $data = compact('no_rm', 'nik', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'no_hp');

        if ($this->pasienModel->create($data)) {
            Helper::setFlash('success', 'Data pasien berhasil ditambahkan.');
            $this->redirect('pasien');
        } else {
            Helper::setFlash('error', 'Gagal menyimpan data pasien.');
            $this->redirect('pasien/create');
        }
    }

    public function edit(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $id = (int)($_GET['id'] ?? 0);
        $pasien = $this->pasienModel->findById($id);

        if (!$pasien) {
            Helper::setFlash('error', 'Data pasien tidak ditemukan.');
            $this->redirect('pasien');
        }

        $this->view('pasien/edit', [
            'title' => 'Ubah Data Pasien - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'pasien' => $pasien
        ]);
    }

    public function update(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';
        $this->requirePostWithCsrf();

        $id = (int)($_POST['id'] ?? 0);
        $pasien = $this->pasienModel->findById($id);

        if (!$pasien) {
            Helper::setFlash('error', 'Data pasien tidak ditemukan.');
            $this->redirect('pasien');
        }

        $nik = trim($_POST['nik'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
        $tempat_lahir = trim($_POST['tempat_lahir'] ?? '');
        $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');

        if (empty($nama) || empty($jenis_kelamin) || empty($alamat)) {
            Helper::setFlash('error', 'Nama Lengkap, Jenis Kelamin, dan Alamat wajib diisi.');
            $this->redirect('pasien/edit?id=' . $id);
        }

        $data = compact('nik', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'no_hp');

        if ($this->pasienModel->update($id, $data)) {
            Helper::setFlash('success', 'Data pasien berhasil diperbarui.');
            $this->redirect('pasien');
        } else {
            Helper::setFlash('error', 'Gagal memperbarui data pasien.');
            $this->redirect('pasien/edit?id=' . $id);
        }
    }

    public function detail(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $id = (int)($_GET['id'] ?? 0);
        $pasien = $this->pasienModel->findById($id);

        if (!$pasien) {
            Helper::setFlash('error', 'Data pasien tidak ditemukan.');
            $this->redirect('pasien');
        }

        $riwayatKunjungan = $this->pasienModel->getKunjunganAndRekamMedis($id);

        $this->view('pasien/detail', [
            'title' => 'Detail Riwayat Pasien - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'pasien' => $pasien,
            'riwayatKunjungan' => $riwayatKunjungan
        ]);
    }
}
