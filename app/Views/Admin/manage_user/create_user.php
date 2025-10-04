<?= $this->extend('Admin/layout/main_admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-person-plus me-2"></i> Tambah User</h3>
        <a href="<?= base_url('users/admin') ?>" class="btn btn-secondary">Kembali</a>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Form Tambah User -->
    <form action="<?= base_url('users/admin/add') ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Nama *</label>
            <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email *</label>
            <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password *</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi Password *</label>
            <input type="password" name="password_confirm" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status Verifikasi *</label>
            <select name="email_verified_at" class="form-select" required>
                <option value="">-- Pilih Status --</option>
                <option value="done">Sudah Diverifikasi</option>
                <option value="non">Belum Diverifikasi</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Role *</label>
            <select name="role" class="form-select" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="guru">Guru</option>
                <option value="siswa">Siswa</option>
            </select>
        </div>

        <div class="d-flex justify-content-end">
            <a href="<?= base_url('users/admin') ?>" class="btn btn-secondary me-2">Batal</a>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-1"></i> Simpan
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>