<?= $this->extend('Siswa/layout/main_siswa') ?>
<?= $this->section('content') ?>

<div class="container p-4">
    <h3><i class="bi bi-journal-text me-2"></i> Edit Jurnal Harian</h3>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('logbook/update/' . $logbook['id']) ?>" method="post"
        enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="magang_id" value="<?= esc($logbook['magang_id']) ?>">

        <!-- Tanggal -->
        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" class="form-control" name="tanggal" value="<?= esc($logbook['tanggal']) ?>" readonly>
        </div>

        <!-- Kegiatan -->
        <div class="mb-3">
            <label class="form-label">Kegiatan</label>
            <textarea class="form-control" name="kegiatan" rows="3" required><?= esc($logbook['kegiatan']) ?></textarea>
        </div>

        <!-- Kendala (muncul kalau status ditolak) -->
        <?php if ($logbook['status_verifikasi'] == 'ditolak'): ?>
            <div class="mb-3">
                <label class="form-label">Kendala / Revisi</label>
                <textarea class="form-control" name="kendala" rows="3"><?= esc($logbook['kendala']) ?></textarea>
            </div>
        <?php endif; ?>

        <!-- File -->
        <div class="mb-3">
            <label class="form-label">Upload File (opsional)</label><br>
            <?php if (!empty($logbook['file'])): ?>
                <a href="<?= base_url('uploads/logbook/' . $logbook['file']) ?>" target="_blank"
                    class="btn btn-sm btn-outline-secondary mb-2">
                    <i class="bi bi-file-earmark-text"></i> Lihat File Lama
                </a><br>
            <?php endif; ?>
            <input type="file" class="form-control" name="file">
            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti file.</small>
        </div>

        <!-- Status Verifikasi -->
        <div class="mb-3">
            <label class="form-label">Status Verifikasi</label>
            <input type="text" class="form-control" value="<?= esc(ucfirst($logbook['status_verifikasi'])) ?>" readonly>
        </div>

        <!-- Tombol -->
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Update
        </button>
        <a href="<?= base_url('siswa/logbook') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </form>
</div>

<?= $this->endSection() ?>