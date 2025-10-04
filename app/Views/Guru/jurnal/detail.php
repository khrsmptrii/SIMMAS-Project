<?= $this->extend('Guru/layout/main_guru') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h4><i class="bi bi-journal-text me-2"></i> Detail Logbook</h4>

    <div class="card mt-3">
        <div class="card-body">
            <p><b>Siswa:</b> <?= esc($logbook['nama_siswa']) ?></p>
            <p><b>Tempat Magang:</b> <?= esc($logbook['nama_perusahaan']) ?></p>
            <p><b>Alamat:</b> <?= esc($logbook['alamat_dudi']) ?></p>
            <p><b>Penanggung Jawab:</b> <?= esc($logbook['penanggung_jawab']) ?></p>
            <p><b>Tanggal:</b> <?= esc($logbook['tanggal']) ?></p>
            <p><b>Kegiatan:</b> <?= esc($logbook['kegiatan']) ?></p>
            <p><b>Kendala:</b> <?= esc($logbook['kendala'] ?? '-') ?></p>

            <?php if ($logbook['file']): ?>
                <p><b>Dokumen:</b>
                    <a href="<?= $logbook['file_url'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-file-earmark-text"></i> Lihat File
                    </a>
                </p>
            <?php endif; ?>

            <?php if ($logbook['status_verifikasi'] !== 'disetujui'): ?>
                <!-- Form Verifikasi dan Komentar Guru hanya tampil kalau belum disetujui -->
                <form action="<?= base_url('logbook/verifikasi/' . $logbook['id']) ?>" method="post" class="mt-3">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="status_verifikasi" class="form-label">Verifikasi</label>
                        <select name="status_verifikasi" class="form-select" required>
                            <option value="disetujui" <?= $logbook['status_verifikasi'] == 'disetujui' ? 'selected' : '' ?>>
                                Setujui</option>
                            <option value="ditolak" <?= $logbook['status_verifikasi'] == 'ditolak' ? 'selected' : '' ?>>Tolak
                            </option>
                            <option value="pending" <?= $logbook['status_verifikasi'] == 'pending' ? 'selected' : '' ?>>Pending
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="catatan_guru" class="form-label">Komentar Guru</label>
                        <textarea name="catatan_guru" class="form-control"
                            rows="3"><?= esc($logbook['catatan_guru'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="<?= base_url('logbook/guru') ?>" class="btn btn-secondary">Kembali</a>
                </form>
            <?php else: ?>
                <!-- Jika sudah disetujui, hanya tampil tombol Kembali -->
                <a href="<?= base_url('logbook/guru') ?>" class="btn btn-secondary mt-3">Kembali</a>
            <?php endif; ?>
        </div>
    </div>
</div>


<?= $this->endSection() ?>