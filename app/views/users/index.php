<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="d-flex">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
    <div id="main-content" class="w-100">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Manajemen User</h4>
                    <p class="text-muted small mb-0">Kelola akun Admin dan Dokter</p>
                </div>
                <a href="<?= Helper::url('users/create') ?>" class="btn btn-primary btn-sm fw-bold">
                    <i class="fa-solid fa-plus me-1"></i> Tambah User
                </a>
            </div>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Username</th>
                                    <th>Nama</th>
                                    <th>Role</th>
                                    <th>Dokter Terhubung</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($userList)): ?>
                                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pengguna.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($userList as $u): ?>
                                        <tr>
                                            <td class="fw-semibold"><?= Helper::e($u['username']) ?></td>
                                            <td><?= Helper::e($u['nama']) ?></td>
                                            <td><?= Helper::e(ucfirst($u['role'])) ?></td>
                                            <td><?= Helper::e($u['nama_dokter'] ?? '-') ?></td>
                                            <td>
                                                <span class="badge <?= $u['status'] === 'aktif' ? 'bg-success' : 'bg-secondary' ?>">
                                                    <?= Helper::e(ucfirst($u['status'])) ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?= Helper::url('users/edit?id=' . (int)$u['id']) ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa-solid fa-pen"></i> Ubah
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
