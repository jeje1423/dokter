<?php

require_once __DIR__ . '/../models/Tindakan.php';

class TindakanController extends Controller {
    private Tindakan $tindakanModel;

    public function __construct() {
        $this->tindakanModel = new Tindakan();
    }

    public function index(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $this->view('tindakan/index', [
            'title' => 'Master Tindakan - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'tindakanList' => $this->tindakanModel->getAll()
        ]);
    }

    public function create(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $this->view('tindakan/form', [
            'title' => 'Tambah Tindakan - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'tindakan' => null
        ]);
    }

    public function store(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';
        $this->requirePostWithCsrf();

        $data = $this->formData();
        if ($data['nama_tindakan'] === '') {
            Helper::setFlash('error', 'Nama tindakan wajib diisi.');
            $this->redirect('tindakan/create');
        }

        if ($this->tindakanModel->create($data)) {
            Helper::setFlash('success', 'Tindakan berhasil ditambahkan.');
        } else {
            Helper::setFlash('error', 'Gagal menyimpan tindakan.');
        }
        $this->redirect('tindakan');
    }

    public function edit(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';

        $id = (int)($_GET['id'] ?? 0);
        $tindakan = $this->tindakanModel->findById($id);
        if (!$tindakan) {
            Helper::setFlash('error', 'Data tindakan tidak ditemukan.');
            $this->redirect('tindakan');
        }

        $this->view('tindakan/form', [
            'title' => 'Ubah Tindakan - Klinik Gigi Dinda Dental Smile Jambi',
            'user' => Auth::user(),
            'tindakan' => $tindakan
        ]);
    }

    public function update(): void {
        $requiredRole = 'admin';
        require_once __DIR__ . '/../middleware/auth.php';
        require_once __DIR__ . '/../middleware/role.php';
        $this->requirePostWithCsrf();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0 || !$this->tindakanModel->findById($id)) {
            Helper::setFlash('error', 'Data tindakan tidak ditemukan.');
            $this->redirect('tindakan');
        }

        $data = $this->formData();
        if ($data['nama_tindakan'] === '') {
            Helper::setFlash('error', 'Nama tindakan wajib diisi.');
            $this->redirect('tindakan/edit?id=' . $id);
        }

        if ($this->tindakanModel->update($id, $data)) {
            Helper::setFlash('success', 'Tindakan berhasil diperbarui.');
        } else {
            Helper::setFlash('error', 'Gagal memperbarui tindakan.');
        }
        $this->redirect('tindakan');
    }

    private function formData(): array {
        $status = trim($_POST['status'] ?? 'aktif');
        return [
            'nama_tindakan' => trim($_POST['nama_tindakan'] ?? ''),
            'keterangan' => trim($_POST['keterangan'] ?? ''),
            'status' => in_array($status, ['aktif', 'nonaktif'], true) ? $status : 'aktif'
        ];
    }
}
