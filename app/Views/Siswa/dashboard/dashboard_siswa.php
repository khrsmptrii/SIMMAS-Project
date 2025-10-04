<?= $this->extend('Siswa/layout/main_siswa') ?>
<?= $this->section('content') ?>

<div class="container-fluid p-4">

    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-1">
                <i class="bi bi-speedometer2"></i> Dashboard Siswa
            </h3>
            <h5 class="text-muted">Halo, Selamat Datang <span class="text-dark"><?= $nama_user ?></span> 👋</h5>
        </div>
        <div class="text-end">
            <div class="fw-semibold mb-1"><?= $tanggal ?></div>
            <span class="badge bg-gradient bg-primary">
                <i class="bi bi-person-circle me-1"></i> <?= $nama_user ?> (<?= $role ?>)
            </span>
        </div>
    </div>

    <div class="row g-3">
        <!-- Sisa Waktu Magang -->
        <div class="col-md-4 col-sm-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body bg-info">
                    <h6 class="text-muted">Sisa Waktu Magang</h6>
                    <h3 class="fw-bold text-dark"><?= $sisa_hari ?> Hari</h3>
                    <div class="progress mt-2" style="height: 8px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $progress_waktu ?>%;"
                            aria-valuenow="<?= $progress_waktu ?>" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                    <small class="text-muted">Progress: <?= $progress_waktu ?>%</small>
                </div>
            </div>
        </div>

        <!-- Tempat Magang -->
        <div class="col-md-4 col-sm-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body bg-light">
                    <h6 class="text-muted">Tempat Magang</h6>
                    <h5 class="fw-semibold text-dark"><?= esc($tempat_magang) ?></h5>
                    <p class="text-muted small mb-0">
                        <i class="bi bi-geo-alt me-1"></i> <?= esc($alamat_magang) ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Peringatan Upload Jurnal -->
        <div class="col-md-4 col-sm-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body bg-warning">
                    <h6 class="text-muted">Peringatan Upload Jurnal</h6>
                    <?php if (isset($peringatan_jurnal) && $peringatan_jurnal): ?>
                        <div class="alert alert-danger d-flex align-items-center p-2 mb-0">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <span>Anda belum mengupload jurnal hari ini!</span>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success d-flex align-items-center p-2 mb-0">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <span>Semua jurnal hari ini sudah diupload.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Tambahan -->
    <div class="row mt-3">
        <div class="col-6">
            <div class="card shadow-sm border-6">
                <div class="card-body">
                    <h6 class="text-muted">Info Tambahan</h6>
                    <ul class="list-unstyled mb-0">
                        <li><i class="bi bi-info-circle me-2 text-primary"></i>Status:
                            <b><?= ucfirst($status_magang) ?></b></li>
                        <li><i class="bi bi-person-badge me-2 text-success"></i>Guru Pembimbing:
                            <b><?= esc($guru_pembimbing) ?></b></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>