<?php
/**
 * View: Detail Dokter (Part 1)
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
                    <h4 class="fw-bold text-dark mb-1">Detail Dokter & Riwayat Pemeriksaan</h4>
                    <p class="text-muted small mb-0">Profil dokter dan daftar rekam medis yang ditangani</p>
                </div>
                <a href="<?= Helper::url('dokter') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-3 border-end">
                            <div class="text-center py-3">
                                <div class="bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                    <i class="fa-solid fa-user-doctor fa-2x"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1"><?= Helper::e($dokter['nama_dokter']) ?></h5>
                                <?php if ($dokter['status'] === 'aktif'): ?>
                                    <span class="badge bg-success px-3 py-2">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger px-3 py-2">Nonaktif</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-9 ps-md-4">
                            <h6 class="text-muted text-uppercase small fw-bold mb-3">Informasi Dokter & Akun Login</h6>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Spesialisasi</small>
                                    <span class="fw-semibold text-dark"><?= Helper::e($dokter['spesialisasi'] ?? '-') ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Nomor HP / WhatsApp</small>
                                    <span class="fw-semibold text-dark"><?= Helper::e($dokter['no_hp'] ?? '-') ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Username Akun</small>
                                    <span class="fw-semibold text-dark"><code><?= Helper::e($dokter['username'] ?? '-') ?></code></span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Status Akun Login</small>
                                    <span class="fw-semibold text-dark"><?= Helper::e(ucfirst($dokter['user_status'] ?? '-')) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
