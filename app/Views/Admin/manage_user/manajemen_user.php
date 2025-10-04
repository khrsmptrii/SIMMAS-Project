<?= $this->extend('Admin/layout/main_admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid p-4">

    <!-- Judul & Tombol -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-2">
            <i class="bi bi-people me-2"></i> <?= $title ?>
        </h3>
        <a href="<?= base_url('users/admin/create_user') ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah User
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success shadow-sm"><?= session()->getFlashdata('success') ?></div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <!-- Pencarian & Filter -->
    <form action="<?= base_url('users/admin') ?>" method="get" class="d-flex flex-wrap gap-2 mb-3 align-items-center">
        <input type="text" name="keyword" class="form-control form-control-sm flex-grow-1"
            placeholder="Cari nama atau email..." value="<?= esc($keyword ?? '') ?>">

        <select name="role_filter" class="form-select form-select-sm w-auto">
            <option value="">-- Semua Role --</option>
            <option value="admin" <?= (isset($role_filter) && $role_filter == 'admin') ? 'selected' : '' ?>>Admin</option>
            <option value="guru" <?= (isset($role_filter) && $role_filter == 'guru') ? 'selected' : '' ?>>Guru</option>
            <option value="siswa" <?= (isset($role_filter) && $role_filter == 'siswa') ? 'selected' : '' ?>>Siswa</option>
        </select>

        <button type="submit" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-search"></i> Cari
        </button>
    </form>

    <!-- Tabel User -->
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Verified at</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="fw-semibold"><?= $u['id'] ?></td>
                            <td><?= esc($u['name']) ?></td>
                            <td><?= esc($u['email']) ?></td>
                            <td>
                                <?php if ($u['role_name'] == 'admin'): ?>
                                    <span class="badge bg-primary">Admin</span>
                                <?php elseif ($u['role_name'] == 'guru'): ?>
                                    <span class="badge bg-warning text-dark">Guru</span>
                                <?php elseif ($u['role_name'] == 'siswa'): ?>
                                    <span class="badge bg-info text-dark">Siswa</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak Diketahui</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($u['email_verified_at']): ?>
                                    <span class="text-success">
                                        <i class="bi bi-check-circle me-1"></i>
                                        <?= date('d-m-Y H:i:s', strtotime($u['email_verified_at'])) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-danger">
                                        <i class="bi bi-x-circle me-1"></i> Belum Diverifikasi
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('users/admin/edit/' . $u['id']) ?>"
                                    class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?= base_url('users/admin/delete/' . $u['id']) ?>"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Yakin ingin menghapus user ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-exclamation-circle me-1"></i> Tidak ada data user
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>