<?php
/**
 * View: Detail & Riwayat Pasien (Part 2)
 */
?>
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-notes-medical me-2 text-primary"></i> Riwayat Kunjungan & Pemeriksaan Medis</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal Kunjungan</th>
                                    <th>Keluhan Awal</th>
                                    <th>Status Kunjungan</th>
                                    <th>Diagnosis & Catatan Medis</th>
                                    <th>Dokter Pemeriksa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($riwayatKunjungan)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat kunjungan untuk pasien ini.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($riwayatKunjungan as $r): ?>
                                        <tr>
                                            <td><?= Helper::formatDateTime($r['tanggal_kunjungan']) ?></td>
                                            <td><?= Helper::e($r['keluhan_awal'] ?? '-') ?></td>
                                            <td>
                                                <?php if ($r['status_kunjungan'] === 'menunggu'): ?>
                                                    <span class="badge bg-warning-subtle text-warning">Menunggu</span>
                                                <?php elseif ($r['status_kunjungan'] === 'diperiksa'): ?>
                                                    <span class="badge bg-info-subtle text-info">Diperiksa</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success-subtle text-success">Selesai</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($r['diagnosis'])): ?>
                                                    <strong>Diagnosis:</strong> <?= Helper::e($r['diagnosis']) ?><br>
                                                    <small class="text-muted">Pemeriksaan: <?= Helper::e($r['hasil_pemeriksaan']) ?></small>
                                                <?php else: ?>
                                                    <span class="text-muted fst-italic">Belum diperiksa / Belum ada rekam medis</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= Helper::e($r['nama_dokter'] ?? '-') ?></td>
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
