<?php
/**
 * View: Daftar Dokter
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
                    <h4 class="fw-bold text-dark mb-1">Manajemen Data Dokter</h4>
                    <p class="text-muted small mb-0">Kelola profil dokter dan akun login sistem</p>
                </div>
                <a href="<?= Helper::url('dokter/create') ?>" class="btn btn-primary fw-bold shadow-sm">
                    <i class="fa-solid fa-user-doctor me-2"></i> Tambah Dokter Baru
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Dokter</th>
                                    <th>Spesialisasi</th>
                                    <th>No. HP</th>
                                    <th>Username Login</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($dokterList)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Data dokter tidak ditemukan.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($dokterList as $d): ?>
                                        <tr>
                                            <td class="fw-bold text-dark"><?= Helper::e($d['nama_dokter']) ?></td>
                                            <td><?= Helper::e($d['spesialisasi'] ?? '-') ?></td>
                                            <td><?= Helper::e($d['no_hp'] ?? '-') ?></td>
                                            <td><code><?= Helper::e($d['username'] ?? '-') ?></code></td>
                                            <td>
                                                <?php if ($d['status'] === 'aktif'): ?>
                                                    <span class="badge bg-success-subtle text-success">Aktif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger">Nonaktif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?= Helper::url('dokter/detail?id=' . $d['id']) ?>" class="btn btn-sm btn-info text-white me-1" title="Detail & Riwayat">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="<?= Helper::url('dokter/edit?id=' . $d['id']) ?>" class="btn btn-sm btn-warning text-white me-1" title="Ubah">
                                                    <i class="fa-solid fa-pen-to-square"></i>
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
