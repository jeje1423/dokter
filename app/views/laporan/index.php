<?php
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="d-flex">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
    <div id="main-content" class="w-100">
        <?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
        <div class="container-fluid p-4">
            <h4 class="fw-bold text-dark mb-1">Laporan</h4>
            <p class="text-muted small mb-4">Pilih jenis laporan yang ingin dilihat atau dicetak</p>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card card-stat h-100">
                        <div class="card-body p-4">
                            <i class="fa-solid fa-notes-medical fa-2x text-primary mb-3"></i>
                            <h5 class="fw-bold">Laporan Rekam Medis</h5>
                            <p class="text-muted small">Data pemeriksaan dokter berdasarkan rentang tanggal pembuatan rekam medis.</p>
                            <a href="<?= Helper::url('laporan/rekam-medis') ?>" class="btn btn-primary btn-sm fw-bold">Buka Laporan</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card card-stat h-100">
                        <div class="card-body p-4">
                            <i class="fa-solid fa-calendar-check fa-2x text-success mb-3"></i>
                            <h5 class="fw-bold">Laporan Kunjungan</h5>
                            <p class="text-muted small">Data kunjungan pasien berdasarkan rentang tanggal kunjungan.</p>
                            <a href="<?= Helper::url('laporan/kunjungan') ?>" class="btn btn-success btn-sm fw-bold">Buka Laporan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
