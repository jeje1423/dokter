<?php
/**
 * View: Daftar Pasien (Part 1)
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
                    <h4 class="fw-bold text-dark mb-1">Manajemen Data Pasien</h4>
                    <p class="text-muted small mb-0">Kelola data pasien dan rekam jejak kunjungan klinik</p>
                </div>
                <a href="<?= Helper::url('pasien/create') ?>" class="btn btn-primary fw-bold shadow-sm">
                    <i class="fa-solid fa-user-plus me-2"></i> Tambah Pasien Baru
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-body p-3">
                    <form action="<?= Helper::url('pasien') ?>" method="GET" class="row g-3">
                        <div class="col-md-10">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                                <input type="text" class="form-control bg-light border-0" name="search" value="<?= Helper::e($search) ?>" placeholder="Cari berdasarkan No. RM, NIK, atau Nama Pasien...">
                            </div>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary fw-bold">Cari</button>
                        </div>
                    </form>
                </div>
            </div>
