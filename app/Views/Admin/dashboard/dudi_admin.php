<?= $this->extend('Admin/layout/main_admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid p-4">

    <!-- Judul -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-buildings me-2"></i> <?= $title ?></h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalDudi">
            <i class="bi bi-plus-circle me-1"></i> Tambah DUDI
        </button>
    </div>

    <!-- Kartu Ringkas -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary shadow-sm">
                <div class="card-body">
                    <h6><i class="bi bi-building me-1"></i> Total DUDI</h6>
                    <h3><?= $cards['total_dudi'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success shadow-sm">
                <div class="card-body">
                    <h6><i class="bi bi-check-circle me-1"></i> DUDI Aktif</h6>
                    <h3><?= $cards['dudi_aktif'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-danger shadow-sm">
                <div class="card-body">
                    <h6><i class="bi bi-x-circle me-1"></i> DUDI Tidak Aktif</h6>
                    <h3><?= $cards['dudi_tidak_aktif'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-warning shadow-sm">
                <div class="card-body">
                    <h6><i class="bi bi-mortarboard-fill me-1"></i> Total Siswa Magang</h6>
                    <h3><?= $cards['siswa_magang'] ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Pencarian & Filter -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center mb-3">
            <label class="me-2">Tampilkan:</label>
            <select id="entriesSelect" class="form-select form-select-sm w-auto">
                <option value="5" selected>5</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
            <span class="ms-2">entri</span>
        </div>

        <div class="input-group w-25">
            <input type="text" class="form-control form-control-sm" placeholder="Cari DUDI...">
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
        </div>
    </div>

    <!-- Tabel -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle" id="tableDudi">
            <thead class="table-light">
                <tr>
                    <th>Perusahaan</th>
                    <th>Kontak</th>
                    <th>Penanggung Jawab</th>
                    <th>Status</th>
                    <th>Siswa Magang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dudi as $d): ?>
                    <tr>
                        <td>
                            <b><?= esc($d['nama']) ?></b><br>
                            <small><?= esc($d['alamat']) ?></small>
                        </td>
                        <td>
                            <i class="bi bi-envelope me-1"></i> <?= esc($d['email']) ?><br>
                            <i class="bi bi-telephone me-1"></i> <?= esc($d['telepon']) ?>
                        </td>
                        <td><?= esc($d['pj']) ?></td>
                        <td>
                            <?php if ($d['status'] === 'Aktif'): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Tidak Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="#" class="badge bg-primary text-decoration-none"><?= $d['siswa'] ?></a>
                        </td>
                        <td>
                            <a href="#" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                            <a href="#" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>
                            <?php if ($d['deleted']): ?>
                                <a href="#" class="btn btn-sm btn-success"><i class="bi bi-arrow-counterclockwise"></i></a>
                            <?php else: ?>
                                <a href="#" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>



<script>
    const selectEntries = document.getElementById('entriesSelect');
    const table = document.getElementById('tableDudi');
    const rows = table.querySelectorAll('tbody tr');

    function showRows(count) {
        rows.forEach((row, index) => {
            row.style.display = (index < count) ? '' : 'none';
        });
    }

    // Tampilkan default (misal 10)
    showRows(parseInt(selectEntries.value));

    // Saat dropdown berubah
    selectEntries.addEventListener('change', function() {
        showRows(parseInt(this.value));
    });
</script>

<?= $this->endSection() ?>