<?= $this->extend('Admin/layout/main_admin') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3>Edit DUDI</h3>

    <form action="<?= base_url('dudi/admin/update/' . $dudi['id']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Nama Perusahaan *</label>
            <input type="text" name="nama_perusahaan" class="form-control" value="<?= esc($dudi['nama_perusahaan']) ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat *</label>
            <textarea name="alamat" class="form-control" rows="2" required><?= esc($dudi['alamat']) ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Telepon *</label>
                <input type="text" name="telepon" class="form-control" value="<?= esc($dudi['telepon']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" value="<?= esc($dudi['email']) ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Penanggung Jawab *</label>
            <input type="text" name="penanggung_jawab" class="form-control"
                value="<?= esc($dudi['penanggung_jawab']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status *</label>
            <select name="status" class="form-select" required>
                <option value="aktif" <?= $dudi['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $dudi['status'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="<?= base_url('dudi/admin') ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>