<?php
/**
 * View: Tambah Pasien Baru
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
                    <h4 class="fw-bold text-dark mb-1">Tambah Pasien Baru</h4>
                    <p class="text-muted small mb-0">Formulir pendaftaran pasien baru klinik gigi</p>
                </div>
                <a href="<?= Helper::url('pasien') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <?php if ($error = Helper::getFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= Helper::e($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <form action="<?= Helper::url('pasien/store') ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nomor Rekam Medis (No. RM) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control bg-light" name="no_rm" value="<?= Helper::e($autoNoRM) ?>" readonly required>
                                <div class="form-text">Nomor Rekam Medis dihasilkan secara otomatis dan unik.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">NIK (Nomor Induk Kependudukan)</label>
                                <input type="text" class="form-control" name="nik" placeholder="16 digit NIK (Opsional)" maxlength="16">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold small">Nama Lengkap Pasien <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama" required placeholder="Masukkan nama lengkap pasien">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempat_lahir" placeholder="Kota kelahiran">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tanggal_lahir">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nomor HP / WhatsApp</label>
                                <input type="text" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold small">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alamat" rows="3" required placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota"></textarea>
                            </div>
                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-primary fw-bold px-4 py-2 shadow-sm">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Data Pasien
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
