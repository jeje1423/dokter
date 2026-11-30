<?php
/**
 * Layout Component: Sidebar
 * Klinik Gigi Dinda Dental Smile Jambi
 */
$role = Auth::role();
$currentUrl = $_GET['url'] ?? '';
?>
<div id="sidebar" class="d-flex flex-column">
    <div class="sidebar-brand">
        <i class="fa-solid fa-tooth fa-2x mb-1"></i>
        <h5 class="fw-bold mb-0">Dinda Dental</h5>
        <small class="text-white-50" style="font-size: 0.75rem;">Rekam Medis Jambi</small>
    </div>

    <div class="p-3 flex-grow-1 overflow-auto">
        <ul class="nav flex-column">
            <li class="nav-item mb-1">
                <span class="text-muted small fw-bold px-3 text-uppercase" style="font-size: 0.7rem;">Menu Utama</span>
            </li>

            <?php if ($role === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentUrl === 'dashboard/admin' ? 'active' : '' ?>" href="<?= Helper::url('dashboard/admin') ?>">
                        <i class="fa-solid fa-chart-pie"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentUrl, 'pasien') === 0 ? 'active' : '' ?>" href="<?= Helper::url('pasien') ?>">
                        <i class="fa-solid fa-injured"></i> Data Pasien
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentUrl, 'dokter') === 0 ? 'active' : '' ?>" href="<?= Helper::url('dokter') ?>">
                        <i class="fa-solid fa-user-doctor"></i> Data Dokter
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentUrl, 'kunjungan') === 0 ? 'active' : '' ?>" href="<?= Helper::url('kunjungan') ?>">
                        <i class="fa-solid fa-calendar-check"></i> Kunjungan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentUrl, 'rekam-medis') === 0 ? 'active' : '' ?>" href="<?= Helper::url('rekam-medis') ?>">
                        <i class="fa-solid fa-notes-medical"></i> Rekam Medis
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentUrl, 'tindakan') === 0 ? 'active' : '' ?>" href="<?= Helper::url('tindakan') ?>">
                        <i class="fa-solid fa-stethoscope"></i> Master Tindakan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentUrl, 'users') === 0 ? 'active' : '' ?>" href="<?= Helper::url('users') ?>">
                        <i class="fa-solid fa-users-gear"></i> Manajemen User
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentUrl, 'laporan') === 0 ? 'active' : '' ?>" href="<?= Helper::url('laporan') ?>">
                        <i class="fa-solid fa-file-lines"></i> Laporan
                    </a>
                </li>
            <?php elseif ($role === 'dokter'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentUrl === 'dashboard/dokter' ? 'active' : '' ?>" href="<?= Helper::url('dashboard/dokter') ?>">
                        <i class="fa-solid fa-chart-pie"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentUrl, 'dokter/kunjungan') === 0 ? 'active' : '' ?>" href="<?= Helper::url('dokter/kunjungan') ?>">
                        <i class="fa-solid fa-clipboard-list"></i> Daftar Kunjungan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentUrl, 'dokter/rekam-medis') === 0 ? 'active' : '' ?>" href="<?= Helper::url('dokter/rekam-medis') ?>">
                        <i class="fa-solid fa-notes-medical"></i> Rekam Medis Pasien
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>

    <div class="p-3 border-top text-center text-muted small">
        <i class="fa-solid fa-shield-halved text-success me-1"></i> Sistem Aktif
    </div>
</div>
