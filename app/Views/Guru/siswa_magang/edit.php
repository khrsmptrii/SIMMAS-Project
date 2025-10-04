<?= $this->extend('Guru/layout/main_guru') ?>
<?= $this->section('content') ?>

<div class="container p-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i> Edit Data Magang</h5>
        </div>
        <div class="card-body">

            <!-- Flash Message -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="<?= base_url('magang/update/' . $magang['id']) ?>" method="post" class="row g-3">
                <?= csrf_field() ?>

                <!-- Tanggal Mulai -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tanggal Mulai *</label>
                    <input type="date" name="tanggal_mulai" class="form-control"
                        value="<?= esc($magang['tanggal_mulai']) ?>" required>
                </div>

                <!-- Tanggal Selesai -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tanggal Selesai *</label>
                    <input type="date" name="tanggal_selesai" class="form-control"
                        value="<?= esc($magang['tanggal_selesai']) ?>" required>
                </div>

                <!-- Status -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Status *</label>
                    <select name="status" id="status" class="form-select" required onchange="toggleNilaiAkhir()">
                        <option value="diterima" <?= $magang['status'] === 'diterima' ? 'selected' : '' ?>>Diterima
                        </option>
                        <option value="ditolak" <?= $magang['status'] === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        <option value="berlangsung" <?= $magang['status'] === 'berlangsung' ? 'selected' : '' ?>>
                            Berlangsung</option>
                        <option value="dibatalkan" <?= $magang['status'] === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan
                        </option>
                        <option value="pending" <?= $magang['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="selesai" <?= $magang['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>

                <!-- Nilai Akhir -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Nilai Akhir</label>
                    <input type="number" name="nilai_akhir" id="nilai_akhir" class="form-control"
                        value="<?= esc($magang['nilai_akhir']) ?>" <?= $magang['status'] === 'selesai' ? '' : 'disabled' ?>>
                </div>

                <!-- Buttons -->
                <div class="col-12 d-flex justify-content-end mt-3">
                    <a href="<?= base_url('magang/index') ?>" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleNilaiAkhir() {
        let status = document.getElementById("status").value;
        let nilaiInput = document.getElementById("nilai_akhir");

        if (status === "selesai") {
            nilaiInput.removeAttribute("disabled");
        } else {
            nilaiInput.setAttribute("disabled", "true");
            nilaiInput.value = "";
        }
    }
</script>

<?= $this->endSection() ?>