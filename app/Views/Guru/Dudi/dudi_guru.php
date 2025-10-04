<?= $this->extend('Guru/layout/main_guru') ?>

<?= $this->section('content') ?>

<div class="container-fluid p-4">

    <!-- Judul -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h3 class="mb-2 mb-md-0">
            <i class="bi bi-buildings me-2"></i> <?= $cards['title'] ?>
        </h3>
    </div>

    <!-- Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 text-center text-bg-primary">
                <div class="card-body">
                    <h6 class="fw-semibold"><i class="bi bi-building me-1"></i> Total DUDI</h6>
                    <h2 class="fw-bold mb-0"><?= $cards['dudibyguru'] ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm h-100 text-center text-bg-warning">
                <div class="card-body">
                    <h6 class="fw-semibold"><i class="bi bi-mortarboard-fill me-1"></i> Siswa Saya</h6>
                    <h2 class="fw-bold mb-0"><?= $cards['siswa_bimbingan'] ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Pencarian & Filter -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center mb-2">
            <label class="me-2 fw-semibold">Tampilkan:</label>
            <select id="entriesSelect" class="form-select form-select-sm w-auto">
                <option value="5" selected>5</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
        </div>

        <form action="<?= base_url('dudi/guru') ?>" method="get" class="d-flex w-100 w-md-25">
            <input type="text" name="keyword" class="form-control form-control-sm me-2" placeholder="Cari DUDI..."
                value="<?= isset($_GET['keyword']) ? esc($_GET['keyword']) : '' ?>">
            <button type="submit" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <p id="dudiInfo" class="text-muted small mb-3"></p>

    <!-- Tabel -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tableDudi">
                    <thead class="table-light">
                        <tr>
                            <th>Perusahaan</th>
                            <th>Kontak</th>
                            <th>Penanggung Jawab</th>
                            <th>Siswa Magang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($dudi)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-danger py-3">
                                    <i class="bi bi-exclamation-circle me-1"></i> Data tidak ditemukan
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($dudi as $d): ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($d['nama_perusahaan']) ?></strong><br>
                                        <small class="text-muted"><?= esc($d['alamat']) ?></small>
                                    </td>
                                    <td>
                                        <div><i class="bi bi-envelope me-1"></i> <?= esc($d['email']) ?></div>
                                        <div><i class="bi bi-telephone me-1"></i> <?= esc($d['telepon']) ?></div>
                                    </td>
                                    <td><?= esc($d['penanggung_jawab']) ?></td>
                                    <td>
                                        <span class="badge bg-gradient bg-primary">
                                            <?= $d['jumlah_siswa'] ?> siswa
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const selectEntries = document.getElementById('entriesSelect');
    const table = document.getElementById('tableDudi');
    const rows = table.querySelectorAll('tbody tr');
    const dudiInfo = document.getElementById('dudiInfo');
    const totalDudi = <?= $cards['dudibyguru'] ?>;

    function showRows(count) {
        let shown = 0;
        rows.forEach((row, index) => {
            if (index < count) {
                row.style.display = '';
                shown++;
            } else {
                row.style.display = 'none';
            }
        });
        dudiInfo.textContent = `Menampilkan ${shown} dari ${totalDudi} DUDI`;
    }

    // Default tampil
    showRows(parseInt(selectEntries.value));

    // Update saat dropdown berubah
    selectEntries.addEventListener('change', function () {
        showRows(parseInt(this.value));
    });
</script>

<?= $this->endSection() ?>