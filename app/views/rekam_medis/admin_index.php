<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="d-flex">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
    <div id="main-content" class="w-100">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
        <div class="container-fluid p-4">
            <h4 class="fw-bold text-dark mb-1">Data Rekam Medis</h4>
            <p class="text-muted small mb-4">Arsip seluruh rekam medis klinik untuk keperluan administrasi</p>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>No RM</th>
                                    <th>Pasien</th>
                                    <th>Dokter</th>
                                    <th>Diagnosis</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($rekamMedisList)): ?>
                                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada rekam medis.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($rekamMedisList as $rm): ?>
                                        <tr>
                                            <td><?= Helper::formatDateTime($rm['created_at']) ?></td>
                                            <td><?= Helper::e($rm['no_rm']) ?></td>
                                            <td><?= Helper::e($rm['nama_pasien']) ?></td>
                                            <td><?= Helper::e($rm['nama_dokter']) ?></td>
                                            <td><?= Helper::e(strlen($rm['diagnosis']) > 60 ? substr($rm['diagnosis'], 0, 60) . '...' : $rm['diagnosis']) ?></td>
                                            <td class="text-center">
                                                <a href="<?= Helper::url('rekam-medis/detail?id=' . (int)$rm['id']) ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa-solid fa-eye"></i> Detail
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
