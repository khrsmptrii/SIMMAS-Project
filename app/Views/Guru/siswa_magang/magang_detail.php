<?= $this->extend('Guru/layout/main_guru') ?>
<?= $this->section('content') ?>

<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-info text-white d-flex align-items-center">
            <i class="bi bi-info-circle me-2"></i>
            <h5 class="mb-0">Detail Magang</h5>
        </div>
        <div class="card-body">
            <h5 class="card-title fw-bold mb-3">
                <?= esc($magang['nama_siswa']) ?> (<?= esc($magang['nis']) ?>)
            </h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><b>Kelas:</b> <?= esc($magang['kelas']) ?></li>
                <li class="list-group-item"><b>Jurusan:</b> <?= esc($magang['jurusan']) ?></li>
                <li class="list-group-item"><b>DUDI:</b> <?= esc($magang['nama_dudi']) ?></li>
                <li class="list-group-item"><b>Alamat DUDI:</b> <?= esc($magang['alamat']) ?></li>
                <li class="list-group-item"><b>Telepon DUDI:</b> <?= esc($magang['telepon']) ?></li>
                <li class="list-group-item"><b>Email DUDI:</b> <?= esc($magang['email']) ?></li>
                <li class="list-group-item"><b>Status:</b>
                    <span class="badge 
                        <?php if ($magang['status'] == 'pending')
                            echo 'bg-warning text-dark'; ?>
                        <?php if ($magang['status'] == 'diterima')
                            echo 'bg-success'; ?>
                        <?php if ($magang['status'] == 'ditolak')
                            echo 'bg-danger'; ?>
                    ">
                        <?= ucfirst(esc($magang['status'])) ?>
                    </span>
                </li>
            </ul>
        </div>
    </div>

    <div class="mt-3">
        <a href="<?= base_url('magang/index') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle"></i> Kembali
        </a>
    </div>
</div>

<?= $this->endSection() ?>