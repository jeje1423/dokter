<?php
/**
 * View: Dashboard Admin (Part 2)
 */
?>
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i> Kunjungan Terbaru</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Tanggal Kunjungan</th>
                                    <th>Keluhan Awal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($latestKunjungan)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data kunjungan.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($latestKunjungan as $k): ?>
                                        <tr>
                                            <td class="fw-bold text-primary"><?= Helper::e($k['no_rm']) ?></td>
                                            <td><?= Helper::e($k['nama_pasien']) ?></td>
                                            <td><?= Helper::formatDateTime($k['tanggal_kunjungan']) ?></td>
                                            <td><?= Helper::e($k['keluhan_awal'] ?? '-') ?></td>
                                            <td>
                                                <?php if ($k['status'] === 'menunggu'): ?>
                                                    <span class="badge bg-warning-subtle text-warning px-2 py-1">Menunggu</span>
                                                <?php elseif ($k['status'] === 'diperiksa'): ?>
                                                    <span class="badge bg-info-subtle text-info px-2 py-1">Diperiksa</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success-subtle text-success px-2 py-1">Selesai</span>
                                                <?php endif; ?>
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
