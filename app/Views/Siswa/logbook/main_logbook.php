<?= $this->extend('Siswa/layout/main_siswa') ?>
<?= $this->section('content') ?>

<div class="container p-4">
    <h3 class="mb-4"><i class="bi bi-journal-text me-2"></i> Jurnal Harian Saya</h3>

    <!-- Reminder -->
    <?php if (!empty($reminder)): ?>
        <div class="alert alert-warning shadow-sm rounded-3 p-3">
            <i class="bi bi-exclamation-triangle me-2"></i> <?= esc($reminder) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success shadow-sm"><?= session()->getFlashdata('success') ?></div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <!-- Stat Cards -->
    <div class="row g-3">
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <i class="bi bi-clipboard-check text-primary fs-2"></i>
                    <h6 class="mt-2 text-muted">Total</h6>
                    <h3 class="fw-bold"><?= $statistik['total'] ?? 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <i class="bi bi-hourglass-split text-warning fs-2"></i>
                    <h6 class="mt-2 text-muted">Pending</h6>
                    <h3 class="fw-bold"><?= $statistik['pending'] ?? 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <i class="bi bi-check-circle-fill text-success fs-2"></i>
                    <h6 class="mt-2 text-muted">Disetujui</h6>
                    <h3 class="fw-bold"><?= $statistik['disetujui'] ?? 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <i class="bi bi-x-circle-fill text-danger fs-2"></i>
                    <h6 class="mt-2 text-muted">Ditolak</h6>
                    <h3 class="fw-bold"><?= $statistik['ditolak'] ?? 0 ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">-- Status --</option>
                        <option value="pending" <?= (service('request')->getGet('status') == 'pending') ? 'selected' : '' ?>>Pending</option>
                        <option value="disetujui" <?= (service('request')->getGet('status') == 'disetujui') ? 'selected' : '' ?>>Disetujui</option>
                        <option value="ditolak" <?= (service('request')->getGet('status') == 'ditolak') ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="bulan" class="form-select">
                        <option value="">-- Bulan --</option>
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?= $m ?>" <?= (service('request')->getGet('bulan') == $m) ? 'selected' : '' ?>>
                                <?= date("F", mktime(0, 0, 0, $m, 1)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tahun" class="form-select">
                        <option value="">-- Tahun --</option>
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>" <?= (service('request')->getGet('tahun') == $y) ? 'selected' : '' ?>>
                                <?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="per_page" class="form-select">
                        <option value="5" <?= (service('request')->getGet('per_page') == 5) ? 'selected' : '' ?>>5</option>
                        <option value="10" <?= (service('request')->getGet('per_page') == 10 || service('request')->getGet('per_page') == '') ? 'selected' : '' ?>>10</option>
                        <option value="20" <?= (service('request')->getGet('per_page') == 20) ? 'selected' : '' ?>>20
                        </option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tombol Tambah -->
    <div class="mt-3">
        <a href="<?= base_url('logbook/create') ?>" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Jurnal
        </a>
    </div>

    <!-- Tabel -->
    <div class="card shadow-sm border-0 mt-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Kegiatan</th>
                            <th>Kendala</th>
                            <th>Status</th>
                            <th>Catatan Guru</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($logbooks)): ?>
                            <?php foreach ($logbooks as $log): ?>
                                <tr>
                                    <td><?= esc($log['tanggal']) ?></td>
                                    <td><?= esc($log['kegiatan']) ?></td>
                                    <td><?= esc($log['kendala']) ?></td>
                                    <td>
                                        <?php if ($log['status_verifikasi'] == 'pending'): ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php elseif ($log['status_verifikasi'] == 'disetujui'): ?>
                                            <span class="badge bg-success">Disetujui</span>
                                        <?php elseif ($log['status_verifikasi'] == 'ditolak'): ?>
                                            <span class="badge bg-danger">Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($log['catatan_guru']) ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('logbook/detail/' . $log['id']) ?>" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if ($log['status_verifikasi'] !== 'disetujui'): ?>
                                            <a href="<?= base_url('logbook/edit/' . $log['id']) ?>" class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('logbook/delete/' . $log['id']) ?>" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus jurnal ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data jurnal</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
        <?= $pager->links() ?>
    </div>
</div>

<?= $this->endSection() ?>