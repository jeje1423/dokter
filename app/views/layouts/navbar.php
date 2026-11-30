<?php
/**
 * Layout Component: Navbar
 * Klinik Gigi Dinda Dental Smile Jambi
 */
$currentUser = Auth::user();
?>
<nav class="navbar navbar-expand navbar-top px-4 sticky-top">
    <div class="container-fluid">
        <button class="btn btn-light text-primary d-lg-none me-2" id="sidebarToggle">
            <i class="fa-solid fa-bars fa-lg"></i>
        </button>
        <span class="navbar-text fw-bold text-dark d-none d-md-inline">
            <i class="fa-solid fa-hospital text-primary me-2"></i> Klinik Gigi Dinda Dental Smile Jambi
        </span>

        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center text-dark" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 38px; height: 38px;">
                        <i class="fa-solid <?= $currentUser['role'] === 'admin' ? 'fa-user-shield' : 'fa-user-doctor' ?>"></i>
                    </div>
                    <div class="d-none d-sm-block text-start">
                        <span class="d-block fw-bold small lh-1"><?= Helper::e($currentUser['nama']) ?></span>
                        <span class="text-muted" style="font-size: 0.75rem; text-transform: uppercase;"><?= Helper::e($currentUser['role']) ?></span>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                    <li>
                        <form action="<?= Helper::url('logout') ?>" method="POST" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                            <button type="submit" class="dropdown-item text-danger fw-bold">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
