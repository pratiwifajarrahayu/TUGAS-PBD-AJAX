<div class="page-head">
  <h1 class="h3 fw-bold text-maroon mb-1">Profil</h1>
  <p class="text-muted mb-0">Data akun yang sedang login &amp; form tambah data mahasiswa.</p>
</div>

<div class="row g-4">
  <div class="col-12 col-lg-5">
    <div class="card h-100">
      <div class="card-header bg-transparent border-0 pb-0">
        <h2 class="h6 fw-semibold text-maroon mb-0">Informasi Akun</h2>
      </div>
      <div class="card-body">
        <dl class="row mb-0">
          <dt class="col-sm-4">Nama</dt>
          <dd class="col-sm-8"><?= html_escape($this->session->userdata('user_name')) ?></dd>
          <dt class="col-sm-4">Email</dt>
          <dd class="col-sm-8"><?= html_escape($this->session->userdata('user_email')) ?></dd>
          <dt class="col-sm-4">Terdaftar</dt>
          <dd class="col-sm-8 mb-0"><?= $user ? html_escape(date('d M Y, H:i', strtotime($user->created_at))) : '-' ?></dd>
        </dl>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-7">
    <div class="card">
      <div class="card-header bg-transparent border-0 pb-0">
        <h2 class="h6 fw-semibold text-maroon mb-0">Tambah Data Mahasiswa</h2>
        <p class="text-muted small mb-0">Isi nama, NPM, program studi, dan semester lalu simpan.</p>
      </div>
      <div class="card-body">
        <?= form_open('profil', array('novalidate' => 'novalidate')) ?>
          <div class="row g-3">
            <div class="col-12">
              <label for="nama" class="form-label">Nama Mahasiswa <span class="text-danger">*</span></label>
              <input type="text" id="nama" name="nama"
                     class="form-control <?= form_error('nama') ? 'is-invalid' : '' ?>"
                     value="<?= set_value('nama') ?>"
                     placeholder="Contoh: Budi Santoso">
              <div class="invalid-feedback"><?= form_error('nama') ?></div>
            </div>

            <div class="col-12 col-md-6">
              <label for="npm" class="form-label">NPM <span class="text-danger">*</span></label>
              <input type="text" id="npm" name="npm" inputmode="numeric"
                     class="form-control <?= form_error('npm') ? 'is-invalid' : '' ?>"
                     value="<?= set_value('npm') ?>"
                     placeholder="Contoh: 2023010001">
              <div class="invalid-feedback"><?= form_error('npm') ?></div>
            </div>

            <div class="col-12 col-md-6">
              <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
              <select id="semester" name="semester"
                      class="form-select <?= form_error('semester') ? 'is-invalid' : '' ?>">
                <option value="">Pilih semester</option>
                <?php for ($i = 1; $i <= 14; $i++): ?>
                  <option value="<?= $i ?>" <?= set_select('semester', (string) $i) ?>>Semester <?= $i ?></option>
                <?php endfor; ?>
              </select>
              <div class="invalid-feedback"><?= form_error('semester') ?></div>
            </div>

            <div class="col-12">
              <label for="prodi" class="form-label">Program Studi <span class="text-danger">*</span></label>
              <select id="prodi" name="prodi"
                      class="form-select <?= form_error('prodi') ? 'is-invalid' : '' ?>">
                <option value="">Pilih program studi</option>
                <?php foreach ($prodi as $p): ?>
                  <option value="<?= html_escape($p) ?>" <?= set_select('prodi', $p) ?>><?= html_escape($p) ?></option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback"><?= form_error('prodi') ?></div>
            </div>
          </div>

          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save me-1"></i>Simpan Data
            </button>
            <a href="<?= site_url('mahasiswa') ?>" class="btn btn-outline-secondary">Lihat Data Mahasiswa</a>
          </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>