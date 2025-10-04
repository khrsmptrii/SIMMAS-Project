<?= $this->extend('Siswa/layout/main_siswa') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <h3 class="mb-4"><i class="bi bi-person-circle me-2"></i> Profil Magang Saya</h3>

    <?php if (!$magang): ?>
        <div class="alert alert-warning shadow-sm rounded-3 p-3">
            <i class="bi bi-info-circle me-2"></i> Anda belum terdaftar magang.
        </div>
    <?php else: ?>
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-body p-4">
                <div class="row g-4 align-items-center">
                    <!-- Avatar / Icon -->
                    <div class="col-md-3 text-center">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center shadow" style="width:120px; height:120px;">
                            <i class="bi bi-person-fill text-secondary" style="font-size:60px;"></i>
                        </div>
                        <h5 class="mt-3"><?= esc($magang['nama_siswa']) ?></h5>
                        <p class="text-muted mb-0"><?= esc($magang['nis']) ?></p>
                        <p class="text-muted"><?= esc($magang['kelas']) ?> <?= esc($magang['jurusan']) ?></p>
                    </div>

                    <!-- Detail Magang -->
                    <div class="col-md-9">
                        <div class="row mb-3">
                            <div class="col-sm-6 mb-2">
                                <p class="mb-1 text-muted">Nama Perusahaan</p>
                                <h6><?= esc($magang['nama_dudi']) ?></h6>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <p class="mb-1 text-muted">Alamat Perusahaan</p>
                                <h6><?= esc($magang['alamat_dudi']) ?></h6>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-6 mb-2">
                                <p class="mb-1 text-muted">Periode Magang</p>
                                <h6><?= esc($magang['tanggal_mulai']) ?> s/d <?= esc($magang['tanggal_selesai']) ?></h6>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <p class="mb-1 text-muted">Status</p>
                                <?php if ($magang['status'] !== 'selesai'): ?>
                                    <span class="badge bg-success px-3 py-2">Aktif</span>
                                <?php elseif ($magang['status'] === 'selesai'): ?>
                                    <span class="badge bg-primary px-3 py-2">Selesai</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary px-3 py-2"><?= esc($magang['status']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-6 mb-2">
                                <p class="mb-1 text-muted">Nilai Akhir</p>
                                <h6><?= esc($magang['nilai_akhir'] ?? '-') ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>