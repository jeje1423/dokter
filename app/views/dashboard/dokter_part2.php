<?php
/**
 * View: Dashboard Dokter (Part 2)
 */
?>
            <!-- Daftar Kunjungan Menunggu -->
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-clipboard-list me-2 text-warning"></i> Daftar Pasien Menunggu Pemeriksaan</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Kelamin</th>
                                    <th>Waktu Kunjungan</th>
                                    <th>Keluhan Awal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($waitingList)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Tidak ada pasien yang menunggu pemeriksaan saat ini.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($waitingList as $w): ?>
                                        <tr>
                                            <td class="fw-bold text-primary"><?= Helper::e($w['no_rm']) ?></td>
                                            <td><?= Helper::e($w['nama_pasien']) ?></td>
                                            <td><?= $w['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                                            <td><?= Helper::formatDateTime($w['tanggal_kunjungan']) ?></td>
                                            <td><?= Helper::e($w['keluhan_awal'] ?? '-') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Riwayat Pemeriksaan Terbaru -->
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-clock-rotate-left me-2 text-success"></i> Riwayat Pemeriksaan Anda Terbaru</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Tanggal</th>
                                    <th>Diagnosis</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($latestRm)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat pemeriksaan yang Anda lakukan.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($latestRm as $rm): ?>
                                        <tr>
                                            <td class="fw-bold text-primary"><?= Helper::e($rm['no_rm']) ?></td>
                                            <td><?= Helper::e($rm['nama_pasien']) ?></td>
                                            <td><?= Helper::formatDateTime($rm['created_at']) ?></td>
                                            <td><?= Helper::e($rm['diagnosis']) ?></td>
                                            <td><?= Helper::e($rm['catatan_dokter'] ?? '-') ?></td>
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
