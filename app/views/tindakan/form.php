<?php
require_once __DIR__ . '/../layouts/header.php';
$isEdit = $tindakan !== null;
?>
<div class="d-flex">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
    <div id="main-content" class="w-100">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><?= $isEdit ? 'Ubah Tindakan' : 'Tambah Tindakan' ?></h4>
                    <p class="text-muted small mb-0">Kelola master data tindakan perawatan</p>
                </div>
                <a href="<?= Helper::url('tindakan') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <form action="<?= Helper::url($isEdit ? 'tindakan/update' : 'tindakan/store') ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                        <?php if ($isEdit): ?>
                            <input type="hidden" name="id" value="<?= (int)$tindakan['id'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nama Tindakan *</label>
                            <input type="text" name="nama_tindakan" class="form-control" value="<?= Helper::e($tindakan['nama_tindakan'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"><?= Helper::e($tindakan['keterangan'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small">Status</label>
                            <select name="status" class="form-select">
                                <option value="aktif" <?= ($tindakan['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="nonaktif" <?= ($tindakan['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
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
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
