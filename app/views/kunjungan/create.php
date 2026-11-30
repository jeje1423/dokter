<?php
/**
 * View: Tambah Kunjungan Pasien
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
                    <h4 class="fw-bold text-dark mb-1">Tambah Kunjungan Pasien</h4>
                    <p class="text-muted small mb-0">Catat kunjungan baru untuk pasien yang sudah terdaftar</p>
                </div>
                <a href="<?= Helper::url('kunjungan') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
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
                    <form action="<?= Helper::url('kunjungan/store') ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold small">Pilih Pasien Terdaftar <span class="text-danger">*</span></label>
                                <select class="form-select" name="pasien_id" required>
                                    <option value="">-- Pilih Pasien --</option>
                                    <?php foreach ($pasienList as $p): ?>
                                        <option value="<?= $p['id'] ?>">
                                            <?= Helper::e($p['no_rm']) ?> - <?= Helper::e($p['nama']) ?> (<?= $p['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?>, Alamat: <?= Helper::e($p['alamat']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Pastikan pasien sudah terdaftar. Jika belum, silakan daftarkan terlebih dahulu melalui menu Data Pasien.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Tanggal & Waktu Kunjungan <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" name="tanggal_kunjungan" value="<?= date('Y-m-d\TH:i') ?>" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold small">Keluhan Awal Pasien</label>
                                <textarea class="form-control" name="keluhan_awal" rows="3" placeholder="Masukkan keluhan atau alasan kedatangan pasien..."></textarea>
                            </div>
                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-primary fw-bold px-4 py-2 shadow-sm">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Kunjungan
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
