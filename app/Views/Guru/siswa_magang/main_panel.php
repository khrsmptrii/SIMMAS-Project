<?= $this->extend('Guru/layout/main_guru') ?>
<?= $this->section('content') ?>

<div class="container-fluid p-4">

    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-2"><i class="bi bi-people me-2"></i> Manajemen Magang</h3>
        <a href="<?= base_url('magang/create') ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Data
        </a>
    </div>

    <!-- Pencarian & Filter -->
    <div class="row mb-3 g-2">
        <div class="col-md-6">
            <form action="<?= base_url('magang/index') ?>" method="get" class="d-flex">
                <input type="text" name="keyword" class="form-control" placeholder="Cari nama siswa, guru, atau DUDI..."
                    value="<?= isset($_GET['keyword']) ? esc($_GET['keyword']) : '' ?>">
                <button type="submit" class="btn btn-outline-primary ms-2">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
        <div class="col-md-3 ms-auto">
            <form action="<?= base_url('magang/index') ?>" method="get">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Status --</option>
                    <option value="pending" <?= ($_GET['status'] ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="diterima" <?= ($_GET['status'] ?? '') == 'diterima' ? 'selected' : '' ?>>Diterima
                    </option>
                    <option value="ditolak" <?= ($_GET['status'] ?? '') == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                    <option value="berlangsung" <?= ($_GET['status'] ?? '') == 'berlangsung' ? 'selected' : '' ?>>
                        Berlangsung</option>
                    <option value="selesai" <?= ($_GET['status'] ?? '') == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    <option value="dibatalkan" <?= ($_GET['status'] ?? '') == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan
                    </option>
                </select>
            </form>
        </div>
    </div>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success shadow-sm"><?= session()->getFlashdata('success') ?></div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <!-- Data Magang -->
    <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle shadow-sm">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Guru Pembimbing</th>
                    <th>DUDI</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th>Nilai Akhir</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($magang)): ?>
                    <?php $no = 1;
                    foreach ($magang as $m): ?>
                        <?php
                        $status = $m['status'];
                        $badge = match ($status) {
                            'pending' => 'bg-warning text-dark',
                            'diterima' => 'bg-success',
                            'ditolak' => 'bg-danger',
                            'berlangsung' => 'bg-primary',
                            'selesai' => 'bg-success',
                            'dibatalkan' => 'bg-secondary',
                            default => 'bg-light text-dark'
                        };
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <strong><?= esc($m['nama_siswa']) ?></strong><br>
                                <small class="text-muted">NIS: <?= esc($m['nis']) ?> | <?= esc($m['kelas']) ?> -
                                    <?= esc($m['jurusan']) ?></small>
                            </td>
                            <td>
                                <strong><?= esc($m['nama_guru'] ?? '-') ?></strong><br>
                                <small class="text-muted">NIP: <?= esc($m['nip_guru'] ?? '-') ?></small>
                            </td>
                            <td><?= esc($m['nama_dudi']) ?></td>
                            <td><span class="badge bg-light text-dark"><?= date('d-m-Y', strtotime($m['tanggal_mulai'])) ?> -
                                    <?= date('d-m-Y', strtotime($m['tanggal_selesai'])) ?></span></td>
                            <td><span class="badge <?= $badge ?>"><?= ucfirst($status) ?></span></td>
                            <td><?= $m['nilai_akhir'] ?? '<span class="text-danger">Belum dinilai</span>' ?></td>
                            <td class="text-center px-2">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="<?= base_url('magang/edit/' . $m['id']) ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= base_url('magang/detail/' . $m['id']) ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('magang/delete/' . $m['id']) ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus data magang ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-danger">Data magang tidak ditemukan</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Mobile View: Card List -->
    <div class="d-md-none">
        <?php if (!empty($magang)): ?>
            <?php foreach ($magang as $m): ?>
                <?php
                $status = $m['status'];
                $badge = match ($status) {
                    'pending' => 'bg-warning text-dark',
                    'diterima' => 'bg-success',
                    'ditolak' => 'bg-danger',
                    'berlangsung' => 'bg-primary',
                    'selesai' => 'bg-success',
                    'dibatalkan' => 'bg-secondary',
                    default => 'bg-light text-dark'
                };
                ?>
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($m['nama_siswa']) ?></h5>
                        <p class="mb-1"><strong>DUDI:</strong> <?= esc($m['nama_dudi']) ?></p>
                        <p class="mb-1"><strong>Periode:</strong> <?= date('d-m-Y', strtotime($m['tanggal_mulai'])) ?> -
                            <?= date('d-m-Y', strtotime($m['tanggal_selesai'])) ?>
                        </p>
                        <span class="badge <?= $badge ?>"><?= ucfirst($status) ?></span>
                        <div class="mt-3 d-flex justify-content-end">
                            <a href="<?= base_url('magang/edit/' . $m['id']) ?>" class="btn btn-sm btn-warning me-2"><i
                                    class="bi bi-pencil-square"></i></a>
                            <a href="<?= base_url('magang/delete/' . $m['id']) ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin ingin menghapus data magang ini?')"><i
                                    class="bi bi-trash"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-danger text-center">Data magang tidak ditemukan</div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>