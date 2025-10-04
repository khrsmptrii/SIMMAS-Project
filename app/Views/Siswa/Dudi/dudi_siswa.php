<?= $this->extend('Siswa/layout/main_siswa') ?>
<?= $this->section('content') ?>

<div class="container p-4">
    <h3 class="mb-4"><i class="bi bi-building me-2"></i> DUDI Tersedia</h3>

    <form method="get" action="<?= site_url('dudi/siswa') ?>" class="mb-3">
        <div class="input-group">
            <input type="text" name="keyword" class="form-control" placeholder="Cari berdasarkan nama atau alamat..."
                value="<?= esc($keyword ?? '') ?>">
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-search"></i> Cari
            </button>
        </div>
    </form>


    <div class="row g-4">
        <?php foreach ($dudi as $d): ?>
            <?php
            // cek apakah siswa sudah daftar di perusahaan ini
            $sudahDaftar = false;
            $status = null;

            foreach ($magangSiswa as $m) {
                if ($m['dudi_id'] == $d['id']) {
                    $sudahDaftar = true;
                    $status = $m['status']; // pending, diterima, ditolak, berlangsung
                    break;
                }
            }
            ?>
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 shadow-lg border-0 rounded-3">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-primary">
                            <i class="bi bi-buildings me-2"></i><?= esc($d['nama_perusahaan']) ?>
                        </h5>
                        <p class="card-text text-muted mb-3">
                            <i class="bi bi-geo-alt me-1"></i><?= esc($d['alamat']) ?>
                        </p>

                        <div class="mt-auto d-flex flex-wrap gap-2">
                            <!-- Detail -->
                            <a href="<?= base_url('dudi/detail/' . $d['id']) ?>" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-eye"></i> Detail
                            </a>

                            <!-- Kondisi Status -->
                            <?php if ($sudahDaftar): ?>
                                <?php if ($status == 'pending'): ?>
                                    <button class="btn btn-sm btn-secondary" disabled>
                                        <i class="bi bi-hourglass-split"></i> Menunggu Verifikasi
                                    </button>
                                <?php elseif (in_array($status, ['diterima', 'berlangsung'])): ?>
                                    <button class="btn btn-sm btn-success" disabled>
                                        <i class="bi bi-check-circle"></i> Sudah Diterima
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-danger" disabled>
                                        <i class="bi bi-x-circle"></i> Ditolak
                                    </button>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if ($sudahDiterima): ?>
                                    <button class="btn btn-sm btn-secondary" disabled>
                                        <i class="bi bi-lock"></i> Tidak Bisa Daftar Lagi
                                    </button>
                                <?php else: ?>
                                    <a href="<?= base_url('dudi/daftar/' . $d['id']) ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-book"></i> Daftar
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</div>

<?= $this->endSection() ?>