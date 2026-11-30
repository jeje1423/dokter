<?php
require_once __DIR__ . '/../layouts/header.php';
$isEdit = $userData !== null;
?>
<div class="d-flex">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
    <div id="main-content" class="w-100">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><?= $isEdit ? 'Ubah User' : 'Tambah User' ?></h4>
                    <p class="text-muted small mb-0">Setiap akun memiliki satu role: Admin atau Dokter</p>
                </div>
                <a href="<?= Helper::url('users') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <form action="<?= Helper::url($isEdit ? 'users/update' : 'users/store') ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                        <?php if ($isEdit): ?>
                            <input type="hidden" name="id" value="<?= (int)$userData['id'] ?>">
                        <?php endif; ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Nama *</label>
                                <input type="text" name="nama" class="form-control" value="<?= Helper::e($userData['nama'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Username *</label>
                                <input type="text" name="username" class="form-control" value="<?= Helper::e($userData['username'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Password <?= $isEdit ? '(kosongkan jika tidak diubah)' : '*' ?></label>
                                <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?>>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Role *</label>
                                <select name="role" id="roleSelect" class="form-select" required>
                                    <option value="admin" <?= ($userData['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="dokter" <?= ($userData['role'] ?? '') === 'dokter' ? 'selected' : '' ?>>Dokter</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Data Dokter</label>
                                <select name="dokter_id" id="dokterSelect" class="form-select">
                                    <option value="">-- Tidak ada --</option>
                                    <?php foreach ($dokterList as $d): ?>
                                        <option value="<?= (int)$d['id'] ?>" <?= (int)($userData['dokter_id'] ?? 0) === (int)$d['id'] ? 'selected' : '' ?>>
                                            <?= Helper::e($d['nama_dokter']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Wajib dipilih jika role Dokter.</small>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small">Status</label>
                                <select name="status" class="form-select">
                                    <option value="aktif" <?= ($userData['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="nonaktif" <?= ($userData['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success fw-bold">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
const roleSelect = document.getElementById('roleSelect');
const dokterSelect = document.getElementById('dokterSelect');
function syncDokter() {
    dokterSelect.disabled = roleSelect.value !== 'dokter';
}
roleSelect.addEventListener('change', syncDokter);
syncDokter();
</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
