<?php
/**
 * View: Daftar Kunjungan Pasien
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
                    <h4 class="fw-bold text-dark mb-1">Manajemen Kunjungan Pasien</h4>
                    <p class="text-muted small mb-0">Catat dan pantau kunjungan pasien ke klinik</p>
                </div>
                <a href="<?= Helper::url('kunjungan/create') ?>" class="btn btn-primary fw-bold shadow-sm">
                    <i class="fa-solid fa-calendar-plus me-2"></i> Tambah Kunjungan Baru
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Waktu Kunjungan</th>
                                    <th>Keluhan Awal</th>
                                    <th>Status</th>
                                    <th>Admin Pencatat</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($kunjunganList)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data kunjungan.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($kunjunganList as $k): ?>
                                        <tr>
                                            <td class="fw-bold text-primary"><?= Helper::e($k['no_rm']) ?></td>
                                            <td class="fw-bold text-dark"><?= Helper::e($k['nama_pasien']) ?></td>
                                            <td><?= Helper::formatDateTime($k['tanggal_kunjungan']) ?></td>
                                            <td><?= Helper::e($k['keluhan_awal'] ?? '-') ?></td>
                                            <td>
                                                <?php if ($k['status'] === 'menunggu'): ?>
                                                    <span class="badge bg-warning-subtle text-warning">Menunggu</span>
                                                <?php elseif ($k['status'] === 'diperiksa'): ?>
                                                    <span class="badge bg-info-subtle text-info">Diperiksa</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success-subtle text-success">Selesai</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= Helper::e($k['nama_admin']) ?></td>
                                            <td class="text-center">
                                                <a href="<?= Helper::url('kunjungan/detail?id=' . $k['id']) ?>" class="btn btn-sm btn-info text-white" title="Detail Kunjungan">
                                                    <i class="fa-solid fa-eye"></i>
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
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
