<?= $this->extend('Admin/layout/main_admin') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h4><i class="bi bi-pencil-square me-2"></i> Edit Pengaturan Sekolah</h4>

    <form action="<?= base_url('settings/update/' . $school['id']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Nama Sekolah</label>
            <input type="text" name="nama_sekolah" class="form-control" value="<?= esc($school['nama_sekolah']) ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" required><?= esc($school['alamat']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control" value="<?= esc($school['telepon']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= esc($school['email']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Website</label>
            <input type="text" name="website" class="form-control" value="<?= esc($school['website']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Kepala Sekolah</label>
            <input type="text" name="kepala_sekolah" class="form-control" value="<?= esc($school['kepala_sekolah']) ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">NPSN</label>
            <input type="text" name="npsn" class="form-control" value="<?= esc($school['npsn']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Logo URL</label>
            <input type="text" name="logo_url" class="form-control" value="<?= esc($school['logo_url']) ?>">
        </div>

        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
        <a href="<?= base_url(relativePath: 'settings') ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>