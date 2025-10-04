<?= $this->extend('Guru/layout/main_guru') ?>
<?= $this->section('content') ?>

<div class="container p-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i> Tambah Data Magang</h5>
        </div>
        <div class="card-body">

            <!-- Flash Message -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif ?>

            <!-- Form -->
            <form action="<?= site_url('magang/add') ?>" method="post" class="row g-3">

                <!-- Siswa -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Siswa</label>
                    <select name="siswa_id" class="form-select" required>
                        <option value="">-- Pilih Siswa --</option>
                        <?php foreach ($siswa_list as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= esc($s['nama']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <!-- DUDI -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">DUDI</label>
                    <select name="dudi_id" class="form-select" required>
                        <option value="">-- Pilih DUDI --</option>
                        <?php foreach ($dudi_list as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= esc($d['nama_perusahaan']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <!-- Tanggal Mulai -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" required>
                </div>

                <!-- Tanggal Selesai -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" required>
                </div>

                <!-- Action Buttons -->
                <div class="col-12 d-flex justify-content-end mt-3">
                    <a href="<?= base_url('magang') ?>" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>