<?php
// Nilai awal input: pakai input terakhir jika validasi gagal, kalau tidak pakai data di session
$val = function ($field) {
    return set_value($field, (string) $this->session->userdata($field));
};
$jurusan_list    = array('Informatika', 'Sistem Informasi', 'Teknik Industri', 'Teknik Komputer', 'Teknik Elektro');
$jurusan_dipilih = $val('jurusan');
?>
<div class="container-fluid py-3">
  <div class="row g-3">

    <!-- ============ INFORMASI AKUN ============ -->
    <div class="col-12 col-lg-5">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header text-white" style="background:#800020;">
          <i class="bi bi-person-badge me-1"></i> Informasi Akun
        </div>
        <div class="card-body">
          <dl class="row mb-0">
            <dt class="col-sm-4">Username</dt>
            <dd class="col-sm-8"><?= html_escape($this->session->userdata('username')) ?></dd>
            <dt class="col-sm-4">NPM</dt>
            <dd class="col-sm-8"><?= html_escape($this->session->userdata('nim')) ?></dd>
            <dt class="col-sm-4">Nama</dt>
            <dd class="col-sm-8"><?= html_escape($this->session->userdata('nama')) ?></dd>
            <dt class="col-sm-4">Email</dt>
            <dd class="col-sm-8"><?= html_escape($this->session->userdata('email')) ?></dd>
            <dt class="col-sm-4">No. HP</dt>
            <dd class="col-sm-8"><?= html_escape($this->session->userdata('no_hp')) ?></dd>
            <dt class="col-sm-4">Jurusan</dt>
            <dd class="col-sm-8 mb-0"><?= html_escape($this->session->userdata('jurusan')) ?></dd>
          </dl>
        </div>
      </div>
    </div>

    <!-- ============ FORM UBAH PROFIL ============ -->
    <div class="col-12 col-lg-7">
      <div class="card border-0 shadow-sm">
        <div class="card-header text-white" style="background:#800020;">
          <i class="bi bi-person-lines-fill me-1"></i> Ubah Profil
        </div>
        <div class="card-body">
          <?= form_open('profil/update', array('novalidate' => 'novalidate')) ?>

            <div class="mb-3">
              <label for="nama" class="form-label">Nama lengkap</label>
              <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap"
                     class="form-control <?= form_error('nama') ? 'is-invalid' : '' ?>"
                     value="<?= html_escape($val('nama')) ?>">
              <div class="invalid-feedback"><?= form_error('nama') ?></div>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" id="email" name="email" placeholder="nama@email.com"
                     class="form-control <?= form_error('email') ? 'is-invalid' : '' ?>"
                     value="<?= html_escape($val('email')) ?>">
              <div class="invalid-feedback"><?= form_error('email') ?></div>
            </div>

            <div class="mb-3">
              <label for="no_hp" class="form-label">No. HP</label>
              <input type="text" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx"
                     class="form-control <?= form_error('no_hp') ? 'is-invalid' : '' ?>"
                     value="<?= html_escape($val('no_hp')) ?>">
              <div class="invalid-feedback"><?= form_error('no_hp') ?></div>
            </div>

            <div class="mb-4">
              <label for="jurusan" class="form-label">Jurusan</label>
              <select id="jurusan" name="jurusan" class="form-select">
                <?php foreach ($jurusan_list as $j): ?>
                  <option value="<?= html_escape($j) ?>" <?= $jurusan_dipilih === $j ? 'selected' : '' ?>><?= html_escape($j) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save me-1"></i> Simpan Profil
            </button>

          <?= form_close() ?>
        </div>
      </div>
    </div>

  </div>
</div>