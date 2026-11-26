<?php
/**
 * View: Detail Kunjungan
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
                    <h4 class="fw-bold text-dark mb-1">Detail Kunjungan Pasien</h4>
                    <p class="text-muted small mb-0">Informasi detail kunjungan dan status penanganan</p>
                </div>
                <a href="<?= Helper::url('kunjungan') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6 border-end">
                            <h6 class="text-muted text-uppercase small fw-bold mb-3">Informasi Pasien</h6>
                            <div class="mb-3">
                                <small class="text-muted d-block">Nomor Rekam Medis (No. RM)</small>
                                <span class="fw-bold text-primary fs-5"><?= Helper::e($kunjungan['no_rm']) ?></span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Nama Lengkap Pasien</small>
                                <span class="fw-semibold text-dark fs-6"><?= Helper::e($kunjungan['nama_pasien']) ?></span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Jenis Kelamin</small>
                                <span class="fw-semibold text-dark"><?= $kunjungan['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Nomor HP</small>
                                <span class="fw-semibold text-dark"><?= Helper::e($kunjungan['no_hp'] ?? '-') ?></span>
                            </div>
                            <div class="mb-0">
                                <small class="text-muted d-block">Alamat</small>
                                <span class="fw-semibold text-dark"><?= Helper::e($kunjungan['alamat']) ?></span>
                            </div>
                        </div>

                        <div class="col-md-6 ps-md-4">
                            <h6 class="text-muted text-uppercase small fw-bold mb-3">Informasi Kunjungan</h6>
                            <div class="mb-3">
                                <small class="text-muted d-block">Waktu Kunjungan</small>
                                <span class="fw-semibold text-dark"><?= Helper::formatDateTime($kunjungan['tanggal_kunjungan']) ?></span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Status Kunjungan</small>
                                <?php if ($kunjungan['status'] === 'menunggu'): ?>
                                    <span class="badge bg-warning-subtle text-warning px-3 py-2 fs-6">Menunggu</span>
                                <?php elseif ($kunjungan['status'] === 'diperiksa'): ?>
                                    <span class="badge bg-info-subtle text-info px-3 py-2 fs-6">Diperiksa</span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success px-3 py-2 fs-6">Selesai</span>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Keluhan Awal</small>
                                <p class="text-dark bg-light p-3 rounded-3 mb-0"><?= Helper::e($kunjungan['keluhan_awal'] ?? '-') ?></p>
                            </div>
                            <div class="mb-0">
                                <small class="text-muted d-block">Dicatat Oleh (Admin)</small>
                                <span class="fw-semibold text-dark"><?= Helper::e($kunjungan['nama_admin']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
