<?php
/**
 * View: Ubah Data Pasien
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
                    <h4 class="fw-bold text-dark mb-1">Ubah Data Pasien</h4>
                    <p class="text-muted small mb-0">Perbarui informasi identitas pasien</p>
                </div>
                <a href="<?= Helper::url('pasien') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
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
                    <form action="<?= Helper::url('pasien/update') ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= $pasien['id'] ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nomor Rekam Medis (No. RM)</label>
                                <input type="text" class="form-control bg-light" value="<?= Helper::e($pasien['no_rm']) ?>" disabled>
                                <div class="form-text">Nomor Rekam Medis bersifat tetap dan tidak dapat diubah.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">NIK</label>
                                <input type="text" class="form-control" name="nik" value="<?= Helper::e($pasien['nik'] ?? '') ?>" maxlength="16">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold small">Nama Lengkap Pasien <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama" value="<?= Helper::e($pasien['nama']) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select" name="jenis_kelamin" required>
                                    <option value="L" <?= $pasien['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="P" <?= $pasien['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempat_lahir" value="<?= Helper::e($pasien['tempat_lahir'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tanggal_lahir" value="<?= Helper::e($pasien['tanggal_lahir'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nomor HP / WhatsApp</label>
                                <input type="text" class="form-control" name="no_hp" value="<?= Helper::e($pasien['no_hp'] ?? '') ?>">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold small">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alamat" rows="3" required><?= Helper::e($pasien['alamat']) ?></textarea>
                            </div>
                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-warning text-white fw-bold px-4 py-2 shadow-sm">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Perbarui Data Pasien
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
