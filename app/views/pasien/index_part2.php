<?php
/**
 * View: Daftar Pasien (Part 2)
 */
?>
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No. RM</th>
                                    <th>NIK</th>
                                    <th>Nama Pasien</th>
                                    <th>JK</th>
                                    <th>Alamat</th>
                                    <th>No. HP</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($pasienList)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Data pasien tidak ditemukan.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($pasienList as $p): ?>
                                        <tr>
                                            <td class="fw-bold text-primary"><?= Helper::e($p['no_rm']) ?></td>
                                            <td><?= Helper::e($p['nik'] ?? '-') ?></td>
                                            <td class="fw-bold text-dark"><?= Helper::e($p['nama']) ?></td>
                                            <td><?= $p['jenis_kelamin'] === 'L' ? 'L' : 'P' ?></td>
                                            <td><?= Helper::e($p['alamat']) ?></td>
                                            <td><?= Helper::e($p['no_hp'] ?? '-') ?></td>
                                            <td class="text-center">
                                                <a href="<?= Helper::url('pasien/detail?id=' . $p['id']) ?>" class="btn btn-sm btn-info text-white me-1" title="Detail & Riwayat">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="<?= Helper::url('pasien/edit?id=' . $p['id']) ?>" class="btn btn-sm btn-warning text-white me-1" title="Ubah">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <nav class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                        <a class="page-link" href="<?= Helper::url('pasien?page=' . $i . '&amp;search=' . urlencode($search)) ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
