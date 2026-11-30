<?php
/**
 * View Form Pembuatan Rekam Medis
 * Klinik Gigi Dinda Dental Smile Jambi
 */
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="d-flex">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
    <div id="main-content" class="w-100">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Form Pemeriksaan Rekam Medis</h4>
                    <p class="text-muted small mb-0">Isi hasil pemeriksaan dan tindakan perawatan pasien</p>
                </div>
                <a href="<?= Helper::url('dokter/rekam-medis') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-primary text-white fw-bold">Identitas Pasien</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Nama Pasien:</strong> <?= Helper::e($kunjungan['nama_pasien']) ?></p>
                            <p class="mb-0"><strong>No RM:</strong> <?= Helper::e($kunjungan['no_rm']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Keluhan Awal:</strong> <?= Helper::e($kunjungan['keluhan_awal'] ?? '-') ?></p>
                            <p class="mb-0"><strong>Waktu Kunjungan:</strong> <?= Helper::formatDateTime($kunjungan['tanggal_kunjungan']) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="<?= Helper::url('dokter/rekam-medis/store') ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                <input type="hidden" name="kunjungan_id" value="<?= (int)$kunjungan['id'] ?>">
                <input type="hidden" name="pasien_id" value="<?= (int)$kunjungan['pasien_id'] ?>">

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Riwayat Penyakit / Alergi</label>
                                <textarea name="riwayat_penyakit" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Hasil Pemeriksaan *</label>
                                <textarea name="hasil_pemeriksaan" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Diagnosis *</label>
                            <textarea name="diagnosis" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Tindakan Perawatan</label>
                            <select name="tindakan_ids[]" class="form-select" multiple>
                                <?php foreach ($tindakanList as $t): ?>
                                    <option value="<?= (int)$t['id'] ?>"><?= Helper::e($t['nama_tindakan']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Tekan Ctrl untuk memilih lebih dari satu tindakan.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Catatan Dokter</label>
                            <textarea name="catatan_dokter" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success fw-bold">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Rekam Medis
                        </button>
                    </div>
                </div>
            </form>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white fw-bold">Riwayat Kunjungan Sebelumnya</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keluhan</th>
                                    <th>Diagnosis</th>
                                    <th>Dokter</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($patientHistory)): ?>
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada riwayat pemeriksaan.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($patientHistory as $h): ?>
                                        <tr>
                                            <td><?= Helper::formatDateTime($h['created_at']) ?></td>
                                            <td><?= Helper::e($h['keluhan_awal'] ?? '-') ?></td>
                                            <td><?= Helper::e($h['diagnosis']) ?></td>
                                            <td><?= Helper::e($h['nama_dokter']) ?></td>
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
