<?php
/**
 * View: Detail & Riwayat Pasien (Part 1)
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
                    <h4 class="fw-bold text-dark mb-1">Detail & Riwayat Pasien</h4>
                    <p class="text-muted small mb-0">Informasi lengkap dan rekam jejak kunjungan pasien</p>
                </div>
                <a href="<?= Helper::url('pasien') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-3 border-end">
                            <div class="text-center py-3">
                                <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                    <i class="fa-solid fa-user fa-2x"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1"><?= Helper::e($pasien['nama']) ?></h5>
                                <span class="badge bg-primary px-3 py-2 fs-6"><?= Helper::e($pasien['no_rm']) ?></span>
                            </div>
                        </div>
                        <div class="col-md-9 ps-md-4">
                            <h6 class="text-muted text-uppercase small fw-bold mb-3">Informasi Identitas Pasien</h6>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">NIK</small>
                                    <span class="fw-semibold text-dark"><?= Helper::e($pasien['nik'] ?? '-') ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Jenis Kelamin</small>
                                    <span class="fw-semibold text-dark"><?= $pasien['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Tempat, Tanggal Lahir</small>
                                    <span class="fw-semibold text-dark"><?= Helper::e($pasien['tempat_lahir'] ?? '-') ?>, <?= Helper::formatDate($pasien['tanggal_lahir']) ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Nomor HP / WhatsApp</small>
                                    <span class="fw-semibold text-dark"><?= Helper::e($pasien['no_hp'] ?? '-') ?></span>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted d-block">Alamat Lengkap</small>
                                    <span class="fw-semibold text-dark"><?= Helper::e($pasien['alamat']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
