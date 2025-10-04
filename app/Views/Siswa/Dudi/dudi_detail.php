<?= $this->extend('Siswa/layout/main_siswa') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <h3 class="mb-4"><i class="bi bi-building me-2"></i> Detail DUDI</h3>

    <div class="card shadow-lg border-0 rounded-3 ">
        <div class="card-body p-4">
            <h4 class="card-title fw-bold text-primary mb-3">
                <i class="bi bi-buildings me-2"></i><?= esc($dudi['nama_perusahaan']) ?>
            </h4>

            <div class="row g-3">
                <div class="col-md-6">
                    <p class="mb-2"><i class="bi bi-geo-alt-fill me-2 text-danger"></i><b>Alamat:</b>
                        <?= esc($dudi['alamat']) ?></p>
                    <p class="mb-2"><i class="bi bi-telephone-fill me-2 text-success"></i><b>Telepon:</b>
                        <?= esc($dudi['telepon']) ?></p>
                    <p class="mb-2"><i class="bi bi-envelope-fill me-2 text-warning"></i><b>Email:</b>
                        <?= esc($dudi['email']) ?></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-2"><i class="bi bi-person-badge-fill me-2 text-info"></i><b>Penanggung Jawab:</b>
                        <?= esc($dudi['penanggung_jawab']) ?></p>
                    <p class="mb-2"><i class="bi bi-people-fill me-2 text-primary"></i><b>Kuota Keseluruhan:</b>
                        <?= esc($dudi['kuota_awal']) ?></p>
                    <p class="mb-2"><i class="bi bi-check2-circle me-2 text-success"></i><b>Sisa Kuota:</b>
                        <?= esc($dudi['sisa_kuota']) ?></p>
                </div>
            </div>

            <div class="mt-3">
                <p class="text-muted"><i class="bi bi-card-text me-2"></i><b>Deskripsi:</b></p>
                <p class="border-start ps-3"><?= esc($dudi['deskripsi']) ?></p>
            </div>

            <div class="d-grid gap-2 mt-4">
                <a href="<?= site_url('dudi/siswa') ?>" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-arrow-left-circle me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>