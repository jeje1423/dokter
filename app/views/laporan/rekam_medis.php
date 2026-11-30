<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="d-flex">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
    <div id="main-content" class="w-100">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
        <div class="content-wrapper p-4">
            <div class="d-print-none">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Laporan Rekam Medis</h4>
                        <p class="text-muted small mb-0">Filter data berdasarkan rentang tanggal pembuatan rekam medis</p>
                    </div>
                    <a href="<?= Helper::url('laporan') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-auto">
                        <input type="date" name="start" class="form-control" value="<?= Helper::e($start) ?>">
                    </div>
                    <div class="col-auto">
                        <input type="date" name="end" class="form-control" value="<?= Helper::e($end) ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <button type="button" onclick="window.print()" class="btn btn-secondary">Cetak</button>
                    </div>
                </form>
            </div>

            <div class="printable">
                <div class="text-center mb-4">
                    <h4>KLINIK GIGI DINDA DENTAL SMILE JAMBI</h4>
                    <h5>Laporan Rekam Medis</h5>
                    <p>Periode: <?= Helper::e($start) ?> s/d <?= Helper::e($end) ?></p>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>No RM</th>
                                <th>Pasien</th>
                                <th>Diagnosis</th>
                                <th>Dokter</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data)): ?>
                                <tr><td colspan="5" class="text-center text-muted">Tidak ada data pada periode ini.</td></tr>
                            <?php else: ?>
                                <?php foreach ($data as $row): ?>
                                    <tr>
                                        <td><?= Helper::formatDateTime($row['created_at']) ?></td>
                                        <td><?= Helper::e($row['no_rm']) ?></td>
                                        <td><?= Helper::e($row['nama_pasien']) ?></td>
                                        <td><?= Helper::e($row['diagnosis']) ?></td>
                                        <td><?= Helper::e($row['nama_dokter']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 text-end">
                    <p>Jambi, <?= date('d-m-Y') ?></p>
                    <br><br><br>
                    <p>( ........................ )</p>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
@media print {
    #sidebar, .navbar-top, .d-print-none { display: none !important; }
    #main-content { margin-left: 0 !important; }
    body { font-size: 12pt; }
    .table { width: 100%; border-collapse: collapse; }
    .table th, .table td { border: 1px solid #000; padding: 5px; }
}
</style>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
