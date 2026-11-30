<?php
/**
 * View: Daftar Kunjungan & Pemeriksaan (Dokter) - Part 2
 */
?>
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-notes-medical me-2 text-success"></i> Riwayat Rekam Medis Pemeriksaan Anda</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Diagnosis</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($completedList)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat rekam medis yang Anda buat.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($completedList as $c): ?>
                                        <tr>
                                            <td><?= Helper::formatDateTime($c['created_at']) ?></td>
                                            <td class="fw-bold text-primary"><?= Helper::e($c['no_rm']) ?></td>
                                            <td class="fw-bold text-dark"><?= Helper::e($c['nama_pasien']) ?></td>
                                            <td><?= Helper::e($c['diagnosis']) ?></td>
                                            <td class="text-center">
                                                <a href="<?= Helper::url('rekam-medis/detail?id=' . $c['id']) ?>" class="btn btn-sm btn-info text-white" title="Detail">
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
