<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Helper::e($title ?? 'Konfirmasi Logout') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-lg rounded-4 p-4 bg-white text-center">
                    <i class="fa-solid fa-right-from-bracket fa-3x text-primary mb-3"></i>
                    <h4 class="fw-bold">Keluar dari sistem?</h4>
                    <p class="text-muted small">Sesi Anda akan diakhiri dan Anda perlu login kembali.</p>
                    <form action="<?= Helper::url('logout') ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">Ya, Logout</button>
                            <a href="<?= Helper::url('dashboard/' . Auth::role()) ?>" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
