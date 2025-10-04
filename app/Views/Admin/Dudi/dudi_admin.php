<?= $this->extend('Admin/layout/main_admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid p-4">

    <!-- Judul & Tombol -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-2">
            <i class="bi bi-buildings me-2"></i> <?= $cards['title'] ?>
        </h3>
        <a href="<?= base_url('dudi/admin/create_dudi') ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah DUDI
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success shadow-sm"><?= session()->getFlashdata('success') ?></div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <!-- Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-md-3">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body text-primary bg-light">
                    <h6 class="fw-bold"><i class="bi bi-building me-1"></i> Total DUDI</h6>
                    <h3 class="fw-bolder"><?= $cards['total_dudi'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body text-success bg-light">
                    <h6 class="fw-bold"><i class="bi bi-check-circle me-1"></i> DUDI Aktif</h6>
                    <h3 class="fw-bolder"><?= $cards['dudi_aktif'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body text-danger bg-light">
                    <h6 class="fw-bold"><i class="bi bi-x-circle me-1"></i> Tidak Aktif</h6>
                    <h3 class="fw-bolder"><?= $cards['dudi_nonaktif'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body text-warning bg-light">
                    <h6 class="fw-bold"><i class="bi bi-mortarboard-fill me-1"></i> Siswa Magang</h6>
                    <h3 class="fw-bolder"><?= $cards['siswa_magang'] ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifikasi -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filter & Search -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div class="d-flex align-items-center">
            <label class="me-2 fw-semibold">Tampilkan:</label>
            <select id="entriesSelect" class="form-select form-select-sm w-auto">
                <option value="5" selected>5</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
            <span class="ms-2">entri</span>
        </div>

        <form action="<?= base_url('dudi/admin') ?>" method="get" class="d-flex" style="max-width:280px;">
            <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Cari DUDI..."
                value="<?= isset($_GET['keyword']) ? esc($_GET['keyword']) : '' ?>">
            <button type="submit" class="btn btn-outline-secondary btn-sm ms-1">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <!-- Info -->
    <p id="dudiInfo" class="mb-2 text-muted small">
        Menampilkan <?= min(count($dudi), 5) ?> dari <?= $cards['total_dudi'] ?> DUDI
    </p>

    <!-- Tabel Data -->
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Perusahaan</th>
                    <th>Kontak</th>
                    <th>Penanggung Jawab</th>
                    <th>Status</th>
                    <th>Siswa Magang</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dudi as $d): ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?= esc($d['nama_perusahaan']) ?></div>
                            <small class="text-muted"><?= esc($d['alamat']) ?></small>
                        </td>
                        <td>
                            <div><i class="bi bi-envelope me-1"></i> <?= esc($d['email']) ?></div>
                            <div><i class="bi bi-telephone me-1"></i> <?= esc($d['telepon']) ?></div>
                        </td>
                        <td><?= esc($d['penanggung_jawab']) ?></td>
                        <td>
                            <?php if ($d['status'] === 'aktif'): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php elseif ($d['status'] === 'nonaktif'): ?>
                                <span class="badge bg-danger">Tidak Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="#" class="badge bg-primary text-decoration-none">
                                <?= $d['jumlah_siswa'] ?>
                            </a>
                        </td>
                        <td class="text-center">
                            <a href="#" class="btn btn-sm btn-outline-info me-1" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= base_url('dudi/admin/edit/' . $d['id']) ?>"
                                class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <?php if ($d['status'] !== 'pending'): ?>
                                <a href="<?= base_url('dudi/admin/delete/' . $d['id']) ?>" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            <?php else: ?>
                                <a href="<?= base_url('dudi/admin/restore/' . $d['id']) ?>"
                                    class="btn btn-sm btn-outline-success"
                                    onclick="return confirm('Yakin ingin mengembalikan data ini?')" title="Restore">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- Script Tampilkan entri -->
<script>
    const selectEntries = document.getElementById('entriesSelect');
    const table = document.getElementById('tableDudi');
    const rows = table?.querySelectorAll('tbody tr') || [];

    function showRows(count) {
        rows.forEach((row, index) => {
            row.style.display = (index < count) ? '' : 'none';
        });
    }

    if (rows.length) {
        showRows(parseInt(selectEntries.value));
        selectEntries.addEventListener('change', function () {
            showRows(parseInt(this.value));
        });
    }
</script>

<?= $this->endSection() ?>