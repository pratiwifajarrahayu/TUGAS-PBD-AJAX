<h2 class="h4 fw-bold text-maroon mb-1">Buat akun</h2>
<p class="text-muted mb-4">Isi data berikut untuk mendaftar.</p>

<?= form_open('register', array('novalidate' => 'novalidate')) ?>
  <div class="mb-3">
    <label for="name" class="form-label">Nama lengkap</label>
    <input type="text" id="name" name="name" autocomplete="name"
           class="form-control <?= form_error('name') ? 'is-invalid' : '' ?>" value="<?= set_value('name') ?>">
    <div class="invalid-feedback"><?= form_error('name') ?></div>
  </div>
  <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" name="email" autocomplete="email"
           class="form-control <?= form_error('email') ? 'is-invalid' : '' ?>" value="<?= set_value('email') ?>">
    <div class="invalid-feedback"><?= form_error('email') ?></div>
  </div>
  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" id="password" name="password" autocomplete="new-password"
           class="form-control <?= form_error('password') ? 'is-invalid' : '' ?>">
    <div class="form-text">Minimal 8 karakter.</div>
    <div class="invalid-feedback"><?= form_error('password') ?></div>
  </div>
  <div class="mb-4">
    <label for="passconf" class="form-label">Konfirmasi password</label>
    <input type="password" id="passconf" name="passconf" autocomplete="new-password"
           class="form-control <?= form_error('passconf') ? 'is-invalid' : '' ?>">
    <div class="invalid-feedback"><?= form_error('passconf') ?></div>
  </div>
  <button type="submit" class="btn btn-primary w-100">Daftar</button>
<?= form_close() ?>

<p class="text-center small mt-4 mb-0">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
