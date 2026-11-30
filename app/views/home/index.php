<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Helper::e($title ?? 'Klinik Gigi Dinda Dental Smile Jambi') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .hero { padding: 100px 0; text-align: center; }
    </style>
</head>
<body>
    <div class="container hero">
        <h1 class="display-4 fw-bold text-primary">Dinda Dental Smile Jambi</h1>
        <p class="lead">Sistem Informasi Rekam Medis Klinik Gigi</p>
        <div class="mt-4">
            <a href="<?= Helper::url('login') ?>" class="btn btn-primary btn-lg px-4">Login ke Sistem</a>
        </div>
    </div>
</body>
</html>
