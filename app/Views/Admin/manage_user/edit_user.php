<?= $this->extend('Admin/layout/main_admin') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h4><i class="bi bi-pencil-square me-2"></i> Edit User</h4>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('users/admin/update/' . $users['id']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Nama *</label>
            <input type="text" name="name" class="form-control" value="<?= esc($users['name']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email *</label>
            <input type="email" name="email" class="form-control" value="<?= esc($users['email']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Role *</label>
            <select name="role" class="form-select" required>
                <option value="admin" <?= $users['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="guru" <?= $users['role'] === 'guru' ? 'selected' : '' ?>>Guru</option>
                <option value="siswa" <?= $users['role'] === 'siswa' ? 'selected' : '' ?>>Siswa</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Status Verifikasi *</label>

            <?php if (!empty($users['email_verified_at'])): ?>
                <!-- Kalau sudah diverifikasi -->
                <input type="text" class="form-control"
                    value="Sudah Diverifikasi pada <?= date('d-m-Y H:i:s', strtotime($users['email_verified_at'])) ?>"
                    disabled>
                <input type="hidden" name="email_verified_at" value="<?= $users['email_verified_at'] ?>">
            <?php else: ?>
                <!-- Kalau belum diverifikasi, masih bisa pilih -->
                <select name="email_verified_at" class="form-select" required>
                    <option value="">Belum Diverifikasi</option>
                    <option value="<?= date('Y-m-d H:i:s') ?>">Sudah Diverifikasi</option>
                </select>
            <?php endif; ?>
        </div>


        <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Simpan</button>
        <a href="<?= base_url('users/admin') ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>