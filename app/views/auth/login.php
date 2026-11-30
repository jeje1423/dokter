<?php
/**
 * View: Login Page
 * Klinik Gigi Dinda Dental Smile Jambi
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Helper::e($title ?? 'Login') ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-login {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 1rem 3rem rgba(0,0,0,.175);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card card-login p-4 bg-white">
                    <div class="text-center mb-4">
                        <i class="fa-solid fa-tooth fa-3x text-primary mb-2"></i>
                        <h4 class="fw-bold text-dark">Dinda Dental Smile</h4>
                        <p class="text-muted small">Sistem Informasi Rekam Medis - Jambi</p>
                    </div>

                    <?php if ($error = Helper::getFlash('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                            <?= Helper::e($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($success = Helper::getFlash('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show small" role="alert">
                            <?= Helper::e($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= Helper::url('login') ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                        <div class="mb-3">
                            <label for="username" class="form-label small fw-bold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <input type="text" class="form-control" id="username" name="username" required autofocus placeholder="Masukkan username">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label small fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password">
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm">
                                <i class="fa-solid fa-right-to-bracket me-2"></i> Login
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4 small text-muted">
                        &copy; <?= date('Y') ?> Klinik Gigi Dinda Dental Smile Jambi
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
