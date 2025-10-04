<?= $this->extend('Guru/layout/main_guru') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h3 class="fw-bold text-primary"><i class="bi bi-speedometer2 me-2"></i> Dashboard Guru</h3>
            <h5 class="text-muted">Halo, Selamat Datang <span class="fw-semibold"><?= $nama_user ?></span> 👋</h5>
        </div>
        <div class="mt-3 mt-md-0 text-md-end">
            <span class="me-3"><b><?= $tanggal ?></b></span>
            <span class="badge bg-primary px-3 py-2"><?= $nama_user ?> (<?= $role ?>)</span>
        </div>
    </div>

    <!-- Ringkasan Cards -->
    <div class="row g-4">
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 rounded-3 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people display-5 text-primary"></i>
                    <h6 class="mt-3 text-muted">Siswa Bimbingan</h6>
                    <h3 class="fw-bold"><?= esc($cards['siswa_bimbingan']) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 rounded-3 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-building display-5 text-success"></i>
                    <h6 class="mt-3 text-muted">DUDI Partner</h6>
                    <h3 class="fw-bold"><?= esc($cards['total_dudi']) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 rounded-3 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-person-workspace display-5 text-warning"></i>
                    <h6 class="mt-3 text-muted">Siswa Magang Aktif</h6>
                    <h3 class="fw-bold"><?= esc($cards['siswa_magang']) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 rounded-3 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-journal-check display-5 text-danger"></i>
                    <h6 class="mt-3 text-muted">Logbook Hari Ini</h6>
                    <h3 class="fw-bold"><?= esc($cards['logbook_today']) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten utama -->
    <div class="row mt-5 g-4">
        <!-- Magang Terbaru -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div
                    class="card-header bg-gradient bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-briefcase me-2"></i> Magang Terbaru</h5>
                    <a href="<?= base_url('magang/index') ?>" class="btn btn-light btn-sm">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($magang_terbaru)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Siswa</th>
                                        <th>Perusahaan</th>
                                        <th>Periode</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($magang_terbaru as $m): ?>
                                        <tr>
                                            <td><?= esc($m['siswa_nama']) ?></td>
                                            <td><?= esc($m['dudi_nama']) ?></td>
                                            <td><?= date('d M Y', strtotime($m['tanggal_mulai'])) ?> -
                                                <?= date('d M Y', strtotime($m['tanggal_selesai'])) ?>
                                            </td>
                                            <td>
                                                <?php if ($m['status'] == 'berlangsung'): ?>
                                                    <span class="badge bg-success"><?= esc($m['status']) ?></span>
                                                <?php elseif ($m['status'] == 'pending'): ?>
                                                    <span class="badge bg-warning text-dark"><?= esc($m['status']) ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary"><?= esc($m['status']) ?></span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">Belum ada data magang terbaru.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- DUDI Aktif -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-gradient bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-building-check me-2"></i> DUDI Aktif</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($dudi_aktif)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Perusahaan</th>
                                        <th>Alamat</th>
                                        <th>Telepon</th>
                                        <th>Email</th>
                                        <th>Jumlah Siswa Magang</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dudi_aktif as $d): ?>
                                        <tr>
                                            <td><?= esc($d['nama']) ?></td>
                                            <td><?= esc($d['alamat']) ?></td>
                                            <td><?= esc($d['telepon']) ?></td>
                                            <td><?= esc($d['email']) ?></td>
                                            <td><span class="badge bg-primary"><?= $d['jumlah'] ?></span></td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">Belum ada data DUDI aktif.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>


</div>


<?= $this->endSection() ?>