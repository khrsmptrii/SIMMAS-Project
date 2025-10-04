<?= $this->extend('Admin/layout/main_admin') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-4">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-speedometer2 me-2"></i> Dashboard Admin</h3>
            <p class="text-muted mb-0">Halo, Selamat Datang <b><?= $nama_user ?></b> 👋</p>
        </div>
        <div class="text-md-end mt-3 mt-md-0">
            <span class="me-3 text-muted"><i class="bi bi-calendar-date me-1"></i><?= $tanggal ?></span>
            <span class="badge bg-primary px-3 py-2 shadow-sm">
                <i class="bi bi-person-badge me-1"></i><?= $nama_user ?> (<?= $role ?>)
            </span>
        </div>
    </div>

    <!-- Cards Statistik -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="icon mb-2 text-primary fs-2">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <h6 class="text-muted">Total Siswa</h6>
                    <h2 class="fw-bold"><?= $cards['total_siswa'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="icon mb-2 text-success fs-2">
                        <i class="bi bi-building-check"></i>
                    </div>
                    <h6 class="text-muted">DUDI Partner</h6>
                    <h2 class="fw-bold"><?= $cards['total_dudi'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="icon mb-2 text-warning fs-2">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <h6 class="text-muted">Siswa Magang</h6>
                    <h2 class="fw-bold"><?= $cards['siswa_magang'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="icon mb-2 text-danger fs-2">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <h6 class="text-muted">Logbook Hari Ini</h6>
                    <h2 class="fw-bold"><?= $cards['logbook_today'] ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel bawah -->
    <div class="row g-4">
        <!-- Magang Terbaru -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-info text-white fw-semibold">
                    <i class="bi bi-clock-history me-2"></i> Magang Terbaru
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>DUDI</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($magang_terbaru as $m): ?>
                                    <tr>
                                        <td><?= esc($m['siswa_nama']) ?></td>
                                        <td><?= esc($m['dudi_nama']) ?></td>
                                        <td>
                                            <?php if ($m['status'] == 'berlangsung'): ?>
                                                <span class="badge bg-success"><?= esc($m['status']) ?></span>
                                            <?php elseif ($m['status'] == 'pending'): ?>
                                                <span class="badge bg-warning text-dark"><?= esc($m['status']) ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-info"><?= esc($m['status']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- DUDI Aktif -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white fw-semibold">
                    <i class="bi bi-building-check me-2"></i> DUDI Aktif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Perusahaan</th>
                                    <th>Jumlah Siswa Magang</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dudi_aktif as $d): ?>
                                    <tr>
                                        <td><?= esc($d['nama']) ?></td>
                                        <td><span class="badge bg-primary"><?= esc($d['jumlah']) ?></span></td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>