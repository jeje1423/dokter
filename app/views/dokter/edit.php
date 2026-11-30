<?php
/**
 * View: Ubah Data Dokter
 */
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="d-flex">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
    <div id="main-content" class="w-100">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Ubah Data Dokter</h4>
                    <p class="text-muted small mb-0">Perbarui profil dokter dan kredensial login</p>
                </div>
                <a href="<?= Helper::url('dokter') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <?php if ($error = Helper::getFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= Helper::e($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <form action="<?= Helper::url('dokter/update') ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= $dokter['id'] ?>">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold small">Nama Dokter <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_dokter" value="<?= Helper::e($dokter['nama_dokter']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Spesialisasi</label>
                                <input type="text" class="form-control" name="spesialisasi" value="<?= Helper::e($dokter['spesialisasi'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nomor HP / WhatsApp</label>
                                <input type="text" class="form-control" name="no_hp" value="<?= Helper::e($dokter['no_hp'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Status Dokter <span class="text-danger">*</span></label>
                                <select class="form-select" name="status" required>
                                    <option value="aktif" <?= $dokter['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="nonaktif" <?= $dokter['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Username Login <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="username" value="<?= Helper::e($dokter['username'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Password Baru</label>
                                <input type="password" class="form-control" name="password" placeholder="Kosongkan jika tidak diubah">
                            </div>
                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-warning text-white fw-bold px-4 py-2 shadow-sm">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Perbarui Data Dokter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
