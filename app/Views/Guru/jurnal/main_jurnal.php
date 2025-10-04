<?= $this->extend('Guru/layout/main_guru') ?>
<?= $this->section('content') ?>

<div class="container-fluid p-4">

    <!-- Judul -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-journal-text me-2"></i> Daftar Jurnal Harian Siswa</h3>
    </div>

    <!-- Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 text-white bg-gradient bg-info h-100">
                <div class="card-body d-flex flex-column align-items-center text-center">
                    <i class="bi bi-calendar-check display-5 mb-2"></i>
                    <h6 class="fw-semibold">Laporan Hari Ini</h6>
                    <h3 class="fw-bold"><?= $statistik['totalHariIni'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 bg-gradient bg-warning h-100">
                <div class="card-body d-flex flex-column align-items-center text-center">
                    <i class="bi bi-hourglass-split display-5 mb-2"></i>
                    <h6 class="fw-semibold">Belum Diverifikasi</h6>
                    <h3 class="fw-bold"><?= $statistik['pending'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 bg-gradient bg-success text-white h-100">
                <div class="card-body d-flex flex-column align-items-center text-center">
                    <i class="bi bi-check-circle-fill display-5 mb-2"></i>
                    <h6 class="fw-semibold">Disetujui</h6>
                    <h3 class="fw-bold"><?= $statistik['diterima'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 bg-gradient bg-danger text-white h-100">
                <div class="card-body d-flex flex-column align-items-center text-center">
                    <i class="bi bi-x-circle-fill display-5 mb-2"></i>
                    <h6 class="fw-semibold">Ditolak</h6>
                    <h3 class="fw-bold"><?= $statistik['ditolak'] ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="get" class="row g-2 align-items-end">
                <div class="col-md-3 col-12">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="pending" <?= $filters['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="diterima" <?= $filters['status'] == 'diterima' ? 'selected' : '' ?>>Diterima
                        </option>
                        <option value="ditolak" <?= $filters['status'] == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3 col-12">
                    <label class="form-label fw-semibold">Tanggal</label>
                    <input type="date" name="tanggal" value="<?= $filters['tanggal'] ?? '' ?>" class="form-control">
                </div>
                <div class="col-md-2 col-12">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Tanggal</th>
                            <th>Kegiatan</th>
                            <th>Status</th>
                            <th>Komentar Guru</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($logbooks)): ?>
                            <?php $no = 1;
                            foreach ($logbooks as $l): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($l['nama_siswa']) ?></td>
                                    <td><?= esc($l['tanggal']) ?></td>
                                    <td><?= esc($l['kegiatan']) ?></td>
                                    <td>
                                        <?php if ($l['status_verifikasi'] == 'pending'): ?>
                                            <span class="badge rounded-pill bg-warning text-dark">
                                                <i class="bi bi-hourglass-split me-1"></i> Pending
                                            </span>
                                        <?php elseif ($l['status_verifikasi'] == 'disetujui'): ?>
                                            <span class="badge rounded-pill bg-success">
                                                <i class="bi bi-check-circle me-1"></i> Disetujui
                                            </span>
                                        <?php elseif ($l['status_verifikasi'] == 'ditolak'): ?>
                                            <span class="badge rounded-pill bg-danger">
                                                <i class="bi bi-x-circle me-1"></i> Ditolak
                                            </span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill bg-secondary">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= !empty($l['catatan_guru']) ? esc($l['catatan_guru']) : '-' ?></td>
                                    <td>
                                        <a href="<?= base_url('logbook/guru/detail/' . $l['id']) ?>"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-info-circle me-1"></i> Belum ada data logbook
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>