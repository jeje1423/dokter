<?php
/**
 * View: Dashboard Dokter (Part 1)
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Dashboard Dokter: <?= Helper::e($user['nama']) ?></h4>
                    <p class="text-muted small mb-0">Daftar tunggu pemeriksaan dan riwayat medis pasien</p>
                </div>
                <div class="text-muted small bg-white px-3 py-2 rounded-3 shadow-sm border">
                    <i class="fa-regular fa-calendar-days me-2 text-success"></i> <?= date('d F Y') ?>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card card-stat p-3 bg-white border-start border-warning border-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-warning-subtle text-warning rounded-3 p-3">
                                <i class="fa-solid fa-hourglass-half fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <span class="text-muted small d-block">Pasien Menunggu Pemeriksaan</span>
                                <h3 class="fw-bold mb-0 text-dark"><?= count($waitingList) ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card card-stat p-3 bg-white border-start border-success border-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-success-subtle text-success rounded-3 p-3">
                                <i class="fa-solid fa-notes-medical fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <span class="text-muted small d-block">Total Pemeriksaan Anda</span>
                                <h3 class="fw-bold mb-0 text-dark"><?= number_format($totalPemeriksaan) ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
