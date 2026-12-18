<h2 class="h4 fw-bold text-maroon mb-1">Lupa password</h2>
<p class="text-muted mb-4">Masukkan email akun Anda untuk membuat tautan reset.</p>

<?= form_open('forgot-password', array('novalidate' => 'novalidate')) ?>
  <div class="mb-4">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" name="email" autocomplete="email"
           class="form-control <?= form_error('email') ? 'is-invalid' : '' ?>" value="<?= set_value('email') ?>">
    <div class="invalid-feedback"><?= form_error('email') ?></div>
  </div>
  <button type="submit" class="btn btn-primary w-100">Buat tautan reset</button>
<?= form_close() ?>

<p class="text-center small mt-4 mb-0"><a href="<?= site_url('login') ?>">Kembali ke login</a></p>
