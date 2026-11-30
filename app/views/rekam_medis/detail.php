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
                    <h4 class="fw-bold text-dark mb-1">Detail Rekam Medis</h4>
                    <p class="text-muted small mb-0">No RM <?= Helper::e($rm['no_rm']) ?> - <?= Helper::e($rm['nama_pasien']) ?></p>
                </div>
                <a href="<?= Helper::url(Auth::isAdmin() ? 'rekam-medis' : 'dokter/rekam-medis') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-primary text-white fw-bold">Identitas Pasien</div>
                        <div class="card-body">
                            <p class="mb-2"><strong>Nama:</strong> <?= Helper::e($rm['nama_pasien']) ?></p>
                            <p class="mb-2"><strong>No RM:</strong> <?= Helper::e($rm['no_rm']) ?></p>
                            <p class="mb-2"><strong>Jenis Kelamin:</strong> <?= $rm['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></p>
                            <p class="mb-2"><strong>Tanggal Lahir:</strong> <?= Helper::formatDate($rm['tanggal_lahir']) ?></p>
                            <p class="mb-0"><strong>Alamat:</strong> <?= Helper::e($rm['alamat']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white fw-bold">Data Pemeriksaan</div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Tanggal Kunjungan</small>
                                    <span class="fw-semibold"><?= Helper::formatDateTime($rm['tanggal_kunjungan']) ?></span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Dokter Pemeriksa</small>
                                    <span class="fw-semibold"><?= Helper::e($rm['nama_dokter']) ?></span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Keluhan Awal</small>
                                <span><?= Helper::e($rm['keluhan_awal'] ?? '-') ?></span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Riwayat Penyakit / Alergi</small>
                                <span><?= Helper::e($rm['riwayat_penyakit'] ?? '-') ?></span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Hasil Pemeriksaan</small>
                                <span><?= Helper::e($rm['hasil_pemeriksaan']) ?></span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Diagnosis</small>
                                <span><?= Helper::e($rm['diagnosis']) ?></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Catatan Dokter</small>
                                <span><?= Helper::e($rm['catatan_dokter'] ?? '-') ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white fw-bold">Tindakan Perawatan</div>
                        <div class="card-body">
                            <?php if (empty($detailTindakan)): ?>
                                <p class="text-muted small mb-0">Tidak ada tindakan yang dicatat.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0">
                                        <thead class="table-light">
                                            <tr><th>Tindakan</th><th>Keterangan</th></tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($detailTindakan as $dt): ?>
                                                <tr>
                                                    <td><?= Helper::e($dt['nama_tindakan']) ?></td>
                                                    <td><?= Helper::e($dt['keterangan'] ?? $dt['deskripsi_tindakan'] ?? '-') ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
