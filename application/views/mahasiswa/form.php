<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-plus me-2"></i>
                    <?= isset($mahasiswa['id']) && $mahasiswa['id'] ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa Baru' ?>
                </h5>
            </div>
            <div class="card-body p-4">
                <?= form_open('mahasiswa/simpan', ['class' => 'needs-validation', 'novalidate' => true]) ?>

                <?php if (isset($mahasiswa['id'])): ?>
                    <input type="hidden" name="id" value="<?= $mahasiswa['id'] ?>">
                <?php endif; ?>

                <!-- NIM -->
                <div class="mb-3">
                    <label for="nim" class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control <?= form_error('nim') ? 'is-invalid' : (set_value('nim') || (isset($mahasiswa['nim']) && $mahasiswa['nim']) ? 'is-valid' : '') ?>" 
                           id="nim" 
                           name="nim" 
                           value="<?= set_value('nim', $mahasiswa['nim'] ?? '') ?>" 
                           placeholder="Contoh: 2021001"
                           required>
                    <div class="invalid-feedback">
                        <?= form_error('nim') ?: 'NIM wajib diisi (minimal 5 karakter).' ?>
                    </div>
                    <div class="valid-feedback">NIM terlihat bagus!</div>
                </div>

                <!-- Nama -->
                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control <?= form_error('nama') ? 'is-invalid' : (set_value('nama') || (isset($mahasiswa['nama']) && $mahasiswa['nama']) ? 'is-valid' : '') ?>" 
                           id="nama" 
                           name="nama" 
                           value="<?= set_value('nama', $mahasiswa['nama'] ?? '') ?>" 
                           placeholder="Masukkan nama lengkap"
                           required>
                    <div class="invalid-feedback">
                        <?= form_error('nama') ?: 'Nama wajib diisi (minimal 3 karakter).' ?>
                    </div>
                    <div class="valid-feedback">Nama sudah benar!</div>
                </div>

                <!-- Jurusan -->
                <div class="mb-3">
                    <label for="jurusan" class="form-label fw-semibold">Jurusan <span class="text-danger">*</span></label>
                    <select class="form-select <?= form_error('jurusan') ? 'is-invalid' : (set_value('jurusan') || (isset($mahasiswa['jurusan']) && $mahasiswa['jurusan']) ? 'is-valid' : '') ?>" 
                            id="jurusan" 
                            name="jurusan" 
                            required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php
                        $jurusan_list = ['Informatika', 'Sistem Informasi', 'Teknik Komputer', 'Teknik Elektro'];
                        $selected_jurusan = set_value('jurusan', $mahasiswa['jurusan'] ?? '');
                        foreach ($jurusan_list as $j):
                        ?>
                            <option value="<?= $j ?>" <?= $selected_jurusan === $j ? 'selected' : '' ?>><?= $j ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">
                        <?= form_error('jurusan') ?: 'Silakan pilih jurusan.' ?>
                    </div>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                    <select class="form-select <?= form_error('status') ? 'is-invalid' : (set_value('status') || (isset($mahasiswa['status']) && $mahasiswa['status']) ? 'is-valid' : '') ?>" 
                            id="status" 
                            name="status" 
                            required>
                        <option value="">-- Pilih Status --</option>
                        <?php
                        $status_list = ['Aktif', 'Cuti', 'Lulus'];
                        $selected_status = set_value('status', $mahasiswa['status'] ?? '');
                        foreach ($status_list as $s):
                        ?>
                            <option value="<?= $s ?>" <?= $selected_status === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">
                        <?= form_error('status') ?: 'Silakan pilih status.' ?>
                    </div>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Data
                    </button>
                    <a href="<?= site_url('mahasiswa') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
