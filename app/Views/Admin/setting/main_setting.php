<?= $this->extend('Admin/layout/main_admin') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success shadow-sm"><?= session()->getFlashdata('success') ?></div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <h4><i class="bi bi-gear me-2"></i> Pengaturan Sekolah</h4>

    <div class="row mt-3">
        <!-- Informasi Sekolah -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-info-circle me-2"></i> Informasi Sekolah</span>
                    <a href="<?= site_url('settings/edit/' . $school['id']) ?>" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil-square"></i> Edit Data
                    </a>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Logo Sekolah</label><br>
                        <?php if (!empty($school['logo_url'])): ?>
                            <img src="<?=$school['logo_url']?>" alt="Logo Sekolah" width="100">
                        <?php else: ?>
                            <span class="text-muted">Belum ada logo</span>
                        <?php endif; ?>
                    </div>

                    <div class="mb-2"><b>Nama Sekolah</b><br> <?= esc($school['nama_sekolah']) ?></div>
                    <div class="mb-2"><b>Alamat</b><br> <?= esc($school['alamat']) ?></div>
                    <div class="mb-2"><b>Telepon</b><br> <?= esc($school['telepon']) ?></div>
                    <div class="mb-2"><b>Email</b><br> <?= esc($school['email']) ?></div>
                    <div class="mb-2"><b>Website</b><br> <?= esc($school['website']) ?></div>
                    <div class="mb-2"><b>Kepala Sekolah</b><br> <?= esc($school['kepala_sekolah']) ?></div>
                    <div class="mb-2"><b>NPSN</b><br> <?= esc($school['npsn']) ?></div>
                </div>
            </div>
        </div>

        <!-- Preview -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-info text-white">
                    <i class="bi bi-eye"></i> Preview Tampilan
                </div>
                <div class="card-body">
                    <h6 class="fw-bold">Dashboard Header</h6>
                    <div class="border p-2 mb-3">
                        <?php if (!empty($school['logo_url'])): ?>
                            <img src="<?=$school['logo_url'] ?>" width="40" class="me-2">
                        <?php endif; ?>
                        <span class="fw-bold"><?= esc($school['nama_sekolah']) ?></span><br>
                        <small>Sistem Informasi Magang</small>
                    </div>

                    <h6 class="fw-bold">Header Rapor/Sertifikat</h6>
                    <div class="border p-2 mb-3 text-center">
                        <?php if (!empty($school['logo_url'])): ?>
                            <img src="<?= $school['logo_url'] ?>" width="50"><br>
                        <?php endif; ?>
                        <b><?= esc($school['nama_sekolah']) ?></b><br>
                        <small><?= esc($school['alamat']) ?> | Telp: <?= esc($school['telepon']) ?></small>
                        <hr>
                        <h6>SERTIFIKAT MAGANG</h6>
                    </div>

                    <h6 class="fw-bold">Dokumen Cetak</h6>
                    <div class="border p-2">
                        <p class="mb-1 fw-bold"><?= esc($school['nama_sekolah']) ?></p>
                        <small>
                            <?= esc($school['alamat']) ?> <br>
                            Telp. <?= esc($school['telepon']) ?> | Email: <?= esc($school['email']) ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>