<?php
/**
 * View: Daftar Kunjungan & Pemeriksaan (Dokter) - Part 1
 */
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="d-flex">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
    <div id="main-content" class="w-100">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
        <div class="container-fluid p-4">
            <?php if ($success = Helper::getFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> <?= Helper::e($success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($error = Helper::getFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= Helper::e($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Daftar Pemeriksaan Rekam Medis</h4>
                    <p class="text-muted small mb-0">Pilih pasien dari antrean untuk melakukan pemeriksaan</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-hourglass-half me-2 text-warning"></i> Pasien Menunggu Pemeriksaan</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Waktu Kunjungan</th>
                                    <th>Keluhan Awal</th>
                                    <th class="text-center">Aksi Pemeriksaan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($waitingList)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Tidak ada pasien menunggu pemeriksaan.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($waitingList as $w): ?>
                                        <tr>
                                            <td class="fw-bold text-primary"><?= Helper::e($w['no_rm']) ?></td>
                                            <td class="fw-bold text-dark"><?= Helper::e($w['nama_pasien']) ?></td>
                                            <td><?= Helper::formatDateTime($w['tanggal_kunjungan']) ?></td>
                                            <td><?= Helper::e($w['keluhan_awal'] ?? '-') ?></td>
                                            <td class="text-center">
                                                <a href="<?= Helper::url('dokter/rekam-medis/create?kunjungan_id=' . $w['id']) ?>" class="btn btn-sm btn-success fw-bold text-white px-3 shadow-sm">
                                                    <i class="fa-solid fa-stethoscope me-1"></i> Periksa
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
