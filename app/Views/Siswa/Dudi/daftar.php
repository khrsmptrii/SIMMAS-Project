<?= $this->extend('Siswa/layout/main_siswa') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3><i class="bi bi-pencil-square me-2"></i> Form Pendaftaran Magang</h3>

    <?php if (!empty(session()->getFlashdata('error'))): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('dudi/simpan-daftar/' . $dudi['id']) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="siswa_id" value="<?= $siswa['id'] ?>">
        <input type="hidden" name="dudi_id" value="<?= $dudi['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Nama Siswa</label>
            <input type="text" class="form-control" value="<?= esc($siswa['nama']) ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">NIS</label>
            <input type="text" class="form-control" value="<?= esc($siswa['nis']) ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <input type="text" class="form-control" value="<?= esc($siswa['kelas']) ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <input type="text" class="form-control" value="<?= esc($siswa['jurusan']) ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Perusahaan</label>
            <input type="text" class="form-control" value="<?= esc($dudi['nama_perusahaan']) ?>" readonly>
        </div>

        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Kirim Pendaftaran</button>
        <a href="<?= base_url('/dudi/siswa') ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>