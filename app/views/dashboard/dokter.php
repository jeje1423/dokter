<?php
/**
 * View: Dashboard Dokter
 * Klinik Gigi Dinda Dental Smile Jambi
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Helper::e($title ?? 'Dashboard Dokter') ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fa-solid fa-tooth me-2"></i> Dinda Dental Smile [Dokter]
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3 small"><i class="fa-solid fa-user-doctor me-1"></i> <?= Helper::e($user['nama']) ?></span>
                <a href="<?= Helper::url('logout') ?>" class="btn btn-light btn-sm fw-bold text-danger">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <?php if ($success = Helper::getFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= Helper::e($success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h3 class="fw-bold text-success mb-3">Selamat Datang, <?= Helper::e($user['nama']) ?>!</h3>
                    <p class="text-muted">Anda berhasil login ke sistem informasi rekam medis Klinik Gigi Dinda Dental Smile Jambi sebagai <strong>Dokter Pemeriksa</strong>.</p>
                    <hr>
                    <div class="alert alert-success mb-0">
                        <i class="fa-solid fa-circle-info me-2"></i> Step 3 (Autentikasi & Role Enforcement) berhasil diuji dan berjalan dengan sempurna. Fitur rekam medis pasien akan hadir pada step berikutnya.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
