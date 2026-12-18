<h2 class="h4 fw-bold text-maroon mb-1">Reset password</h2>
<p class="text-muted mb-4">Buat password baru untuk akun Anda.</p>

<?= form_open('reset-password/'.$token, array('novalidate' => 'novalidate')) ?>
  <div class="mb-3">
    <label for="password" class="form-label">Password baru</label>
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
  <button type="submit" class="btn btn-primary w-100">Simpan password baru</button>
<?= form_close() ?>
