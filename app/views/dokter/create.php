<?php
/**
 * View: Tambah Dokter Baru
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
                    <h4 class="fw-bold text-dark mb-1">Tambah Dokter Baru</h4>
                    <p class="text-muted small mb-0">Pendaftaran profil dokter dan pembuatan akun login</p>
                </div>
                <a href="<?= Helper::url('dokter') ?>" class="btn btn-outline-secondary btn-sm fw-bold">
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
                    <form action="<?= Helper::url('dokter/store') ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold small">Nama Dokter (Lengkap dengan Gelar) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_dokter" required placeholder="Contoh: drg. Dinda Pratiwi, Sp.KG">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Spesialisasi</label>
                                <input type="text" class="form-control" name="spesialisasi" placeholder="Contoh: Dokter Gigi Umum / Spesialis Konservasi Gigi" value="Dokter Gigi Umum">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nomor HP / WhatsApp</label>
                                <input type="text" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Status Dokter <span class="text-danger">*</span></label>
                                <select class="form-select" name="status" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Username Login <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="username" required placeholder="Username untuk login">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Password Login <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password" required placeholder="Password akun">
                            </div>
                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-primary fw-bold px-4 py-2 shadow-sm">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Data Dokter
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
