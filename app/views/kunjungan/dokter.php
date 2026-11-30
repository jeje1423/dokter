<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="d-flex">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
    <div id="main-content" class="w-100">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
        <div class="container-fluid p-4">
            <h4 class="fw-bold text-dark mb-1">Daftar Kunjungan</h4>
            <p class="text-muted small mb-4">Pasien yang menunggu pemeriksaan</p>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Waktu</th>
                                    <th>No RM</th>
                                    <th>Pasien</th>
                                    <th>Keluhan Awal</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($waitingList)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada pasien yang menunggu pemeriksaan.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($waitingList as $k): ?>
                                        <tr>
                                            <td><?= Helper::formatDateTime($k['tanggal_kunjungan']) ?></td>
                                            <td><?= Helper::e($k['no_rm']) ?></td>
                                            <td><?= Helper::e($k['nama_pasien']) ?></td>
                                            <td><?= Helper::e($k['keluhan_awal'] ?? '-') ?></td>
                                            <td class="text-center">
                                                <a href="<?= Helper::url('dokter/rekam-medis/create?kunjungan_id=' . (int)$k['id']) ?>" class="btn btn-sm btn-primary">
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
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
