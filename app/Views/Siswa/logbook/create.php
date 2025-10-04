<?= $this->extend('Siswa/layout/main_siswa') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4">
                    <h4 class="mb-0"><i class="bi bi-journal-text me-2"></i> Tambah Jurnal Harian</h4>
                </div>
                <div class="card-body p-4">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger mb-4">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('logbook/simpan') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="magang_id" value="<?= esc($magang_id) ?>">

                    <!-- Tanggal -->
                    <div class="mb-3">
                        <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                        <input type="text" class="form-control form-control-lg" 
                               name="tanggal" value="<?= date('Y-m-d') ?>" readonly>
                    </div>

                    <!-- Kegiatan -->
                    <div class="mb-3">
                        <label for="kegiatan" class="form-label fw-semibold">Kegiatan</label>
                        <textarea name="kegiatan" id="kegiatan" rows="4" 
                                  class="form-control form-control-lg" 
                                  placeholder="Tuliskan kegiatan harian Anda..." required></textarea>
                    </div>

                    <!-- Kendala (jika status ditolak) -->
                    <?php if (isset($logbook) && $logbook['status_verifikasi'] === 'ditolak'): ?>
                        <div class="mb-3">
                            <label for="kendala" class="form-label fw-semibold text-danger">
                                Kendala (harus diperbaiki)
                            </label>
                            <textarea name="kendala" id="kendala" rows="3" 
                                      class="form-control form-control-lg"><?= esc($logbook['kendala']) ?></textarea>
                        </div>
                    <?php endif; ?>

                    <!-- Upload File -->
                    <div class="mb-3">
                        <label for="file" class="form-label fw-semibold">Upload Bukti/Dokumen</label>
                        <input type="file" name="file" 
                               class="form-control form-control-lg" 
                               accept=".pdf,.jpg,.png,.jpeg,.doc,.docx" required>
                        <div class="form-text">Format: PDF, JPG, PNG, DOC (Maks. 2MB)</div>
                    </div>

                    <!-- Status Verifikasi -->
                    <div class="mb-3">
                        <label for="status_verifikasi" class="form-label fw-semibold">Status Verifikasi</label>
                        <input type="text" class="form-control form-control-lg" 
                               name="status_verifikasi" value="Menunggu verifikasi" readonly>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="<?= base_url('logbook/siswa') ?>" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</div>

<?= $this->endSection() ?>
