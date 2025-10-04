<?= $this->extend('Siswa/layout/main_siswa') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <h3 class="mb-4"><i class="bi bi-journal-text me-2"></i> Detail Jurnal Harian</h3>

    <div class="card shadow border-0 rounded-3">
        <div class="card-body p-4">

            <!-- Tanggal -->
            <div class="row mb-3">
                <div class="col-md-3 fw-bold text-muted">Tanggal</div>
                <div class="col-md-9"><?= esc($logbook['tanggal']) ?></div>
            </div>

            <!-- Kegiatan -->
            <div class="row mb-3">
                <div class="col-md-3 fw-bold text-muted">Kegiatan</div>
                <div class="col-md-9"><?= esc($logbook['kegiatan']) ?></div>
            </div>

            <!-- Kendala -->
            <div class="row mb-3">
                <div class="col-md-3 fw-bold text-muted">Kendala</div>
                <div class="col-md-9"><?= esc($logbook['kendala'] ?? '-') ?></div>
            </div>

            <!-- Status -->
            <div class="row mb-3">
                <div class="col-md-3 fw-bold text-muted">Status Verifikasi</div>
                <div class="col-md-9">
                    <?php if ($logbook['status_verifikasi'] == 'pending'): ?>
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i
                                class="bi bi-hourglass-split"></i> Pending</span>
                    <?php elseif ($logbook['status_verifikasi'] == 'disetujui'): ?>
                        <span class="badge bg-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill"></i>
                            Disetujui</span>
                    <?php else: ?>
                        <span class="badge bg-danger px-3 py-2 rounded-pill"><i class="bi bi-x-circle-fill"></i>
                            Ditolak</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Catatan Guru -->
            <div class="row mb-3">
                <div class="col-md-3 fw-bold text-muted">Catatan Guru</div>
                <div class="col-md-9"><?= esc($logbook['catatan_guru'] ?? '-') ?></div>
            </div>

            <!-- File -->
            <div class="row mb-3">
                <div class="col-md-3 fw-bold text-muted">File Bukti</div>
                <div class="col-md-9">
                    <?php if (!empty($logbook['file_url'])): ?>
                        <a href="<?= $logbook['file_url'] ?>" target="_blank"
                            class="btn btn-sm btn-outline-info rounded-pill">
                            <i class="bi bi-file-earmark-text"></i> Lihat File
                        </a>
                    <?php else: ?>
                        <span class="text-muted">Tidak ada file</span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Aksi -->
            <div class="mt-4 d-flex flex-wrap gap-2">
                <a href="<?= base_url('logbook/siswa') ?>" class="btn btn-outline-secondary rounded-pill">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <?php if ($logbook['status_verifikasi'] != 'disetujui'): ?>
                    <a href="<?= base_url('logbook/edit/' . $logbook['id']) ?>"
                        class="btn btn-outline-primary rounded-pill">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="<?= base_url('siswa/logbook/delete/' . $logbook['id']) ?>" method="post" class="d-inline"
                        onsubmit="return confirm('Yakin hapus jurnal ini?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger rounded-pill">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
