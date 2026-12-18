<div class="page-head d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div>
    <h1 class="h3 fw-bold text-maroon mb-1">Data Mahasiswa</h1>
    <p class="text-muted mb-0">Daftar seluruh mahasiswa terdaftar. Cari dan ubah data tanpa reload halaman.</p>
  </div>
  <a href="<?= site_url('mahasiswa/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah mahasiswa</a>
</div>

<!-- ============ Cari & Update Mahasiswa (AJAX + JSON) ============ -->
<div class="card mb-4" id="card-ajax">
  <div class="card-header fw-semibold text-maroon">
    <i class="bi bi-search me-2"></i>Cari &amp; Ubah Data Mahasiswa
  </div>
  <div class="card-body p-3 p-md-4">

    <!-- Form pencarian (tidak pernah di-submit ke server; ditangani jQuery) -->
    <form id="form-cari" novalidate>
      <label for="cari-id" class="form-label">ID Mahasiswa</label>
      <div class="input-group">
        <input type="text" id="cari-id" class="form-control" inputmode="numeric"
               placeholder="Masukkan ID mahasiswa, mis. 1" autocomplete="off">
        <button type="submit" id="btn-cari" class="btn btn-primary">
          <i class="bi bi-search me-1"></i>Cari
        </button>
      </div>
      <div class="form-text">ID tertera di bawah NIM pada tabel daftar mahasiswa di bawah.</div>
      
    </form>

    <!-- Area notifikasi -->
    <div id="notif" class="mt-3" aria-live="polite"></div>

    <hr class="my-4">

    <!-- Form data mahasiswa (diisi otomatis dari JSON) -->
    <form id="form-mahasiswa" novalidate>
      <input type="hidden" id="mhs-id" name="id">

      <div class="row g-3">
        <div class="col-md-4">
          <label for="mhs-nim" class="form-label">NPM</label>
          <input type="text" id="mhs-nim" name="nim" class="form-control" maxlength="20" disabled>
          <div class="invalid-feedback" id="err-nim"></div>
        </div>
        <div class="col-md-8">
          <label for="mhs-nama" class="form-label">Nama Lengkap</label>
          <input type="text" id="mhs-nama" name="nama" class="form-control" maxlength="100" disabled>
          <div class="invalid-feedback" id="err-nama"></div>
        </div>
        <div class="col-12">
          <label for="mhs-email" class="form-label">Email</label>
          <input type="email" id="mhs-email" name="email" class="form-control" maxlength="100" disabled>
          <div class="invalid-feedback" id="err-email"></div>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-2 mt-4">
        <button type="submit" id="btn-simpan" class="btn btn-primary" disabled>
          <i class="bi bi-save me-1"></i>Simpan Perubahan
        </button>
        <button type="button" id="btn-reset" class="btn btn-outline-secondary">
          <i class="bi bi-x-circle me-1"></i>Kosongkan
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ============ Daftar Mahasiswa ============ -->
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="tabel-mahasiswa">
      <thead>
        <tr>
          <th>NIM</th><th>Nama</th><th class="d-none d-md-table-cell">Prodi</th>
          <th class="d-none d-sm-table-cell">Semester</th><th>Status</th><th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($mahasiswa)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data mahasiswa.</td></tr>
        <?php endif; ?>
        <?php foreach ($mahasiswa as $row): ?>
          <tr id="row-<?= (int) $row->id ?>">
            <td>
              <span data-col="nim"><?= html_escape($row->nim) ?></span>
              <div class="small text-muted">ID: <?= (int) $row->id ?></div>
            </td>
            <td><span data-col="nama"><?= html_escape($row->nama) ?></span><div class="small text-muted" data-col="email"><?= html_escape($row->email) ?></div></td>
            <td class="d-none d-md-table-cell"><?= html_escape($row->prodi) ?></td>
            <td class="d-none d-sm-table-cell"><?= html_escape($row->kelas) ?></td>
            <td><?= status_badge($row->status) ?></td>
            <td class="text-end text-nowrap">
              <button type="button" class="btn btn-sm btn-outline-primary btn-muat" data-id="<?= (int) $row->id ?>" aria-label="Ubah lewat form di atas" title="Ubah lewat form di atas"><i class="bi bi-search"></i></button>
              <a href="<?= site_url('mahasiswa/edit/'.$row->id) ?>" class="btn btn-sm btn-outline-maroon" aria-label="Edit"><i class="bi bi-pencil"></i></a>
              <?= form_open('mahasiswa/hapus/'.$row->id, array('class' => 'd-inline', 'data-confirm' => html_escape('Hapus data '.$row->nama.'?'))) ?>
                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button>
              <?= form_close() ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- jQuery (dimuat di sini agar layout bersama tidak perlu diubah) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function () {

  // Endpoint controller CodeIgniter.
  // Hanya path (tanpa host) agar request selalu ke origin yang sama dengan halaman ini,
  // sekalipun $config['base_url'] kosong / terdeteksi sebagai host lain (localhost vs 127.0.0.1 vs [::1]).
  var URL_GET    = '<?= parse_url(site_url('mahasiswa/get_mahasiswa'), PHP_URL_PATH) ?>';
  var URL_UPDATE = '<?= parse_url(site_url('mahasiswa/update'), PHP_URL_PATH) ?>';

  var $notif = $('#notif');
  var $fields = $('#mhs-nim, #mhs-nama, #mhs-email');
  var notifTimer = null;

  // ---------- Helper tampilan ----------
  function showNotif(type, message) {
    clearTimeout(notifTimer);
    var icons = { success: 'check-circle-fill', danger: 'exclamation-triangle-fill', info: 'info-circle-fill' };
    var $alert = $('<div class="alert alert-dismissible fade show mb-0" role="alert"></div>')
      .addClass('alert-' + type)
      .append($('<i class="bi me-2"></i>').addClass('bi-' + icons[type]))
      .append(document.createTextNode(message))          // .text-safe: tidak menafsirkan HTML
      .append('<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>');
    $notif.empty().append($alert);
    if (type === 'success') {
      notifTimer = setTimeout(function () { $alert.fadeOut(300, function () { $(this).remove(); }); }, 5000);
    }
  }

  function clearFieldErrors() {
    $fields.removeClass('is-invalid');
    $('#form-mahasiswa .invalid-feedback').text('');
    $('#cari-id').removeClass('is-invalid');
  }

  function setFormEnabled(enabled) {
    $fields.prop('disabled', !enabled);
    $('#btn-simpan').prop('disabled', !enabled);
  }

  function fillForm(d) {
    $('#mhs-id').val(d.id);
    $('#mhs-nim').val(d.nim);
    $('#mhs-nama').val(d.nama);
    $('#mhs-email').val(d.email);
    setFormEnabled(true);
  }

  function emptyForm() {
    $('#mhs-id, #mhs-nim, #mhs-nama, #mhs-email').val('');
    setFormEnabled(false);
    clearFieldErrors();
  }

  function setLoading($btn, loading, html) {
    if (loading) {
      $btn.data('orig', $btn.html()).prop('disabled', true)
          .html('<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>' + html);
    } else {
      $btn.html($btn.data('orig')).prop('disabled', false);
    }
  }

  // Ambil pesan dari respons server (JSON) atau pesan umum bila request gagal
  function errorMessage(xhr, textStatus) {
    if (xhr.responseJSON && xhr.responseJSON.message) { return xhr.responseJSON.message; }
    if (xhr.status === 0)            { return 'Tidak dapat terhubung ke server. Periksa koneksi atau server XAMPP Anda.'; }
    if (textStatus === 'parsererror') { return 'Respons server bukan JSON yang valid.'; }
    return 'Request AJAX gagal (HTTP ' + xhr.status + '). Silakan coba lagi.';
  }

  // ---------- A. PENCARIAN: AJAX GET -> JSON ----------
  function cariMahasiswa(id) {
    id = $.trim(String(id));
    clearFieldErrors();

    if (id === '') {
      $('#cari-id').addClass('is-invalid').focus();
      return showNotif('danger', 'ID mahasiswa tidak boleh kosong.');
    }
    if (!/^\d+$/.test(id)) {
      $('#cari-id').addClass('is-invalid').focus();
      return showNotif('danger', 'ID mahasiswa harus berupa angka.');
    }

    var $btn = $('#btn-cari');
    setLoading($btn, true, 'Mencari...');

    $.ajax({
      url: URL_GET + '/' + encodeURIComponent(id),
      type: 'GET',
      dataType: 'json'
    })
    .done(function (res) {
      if (res.status) {
        fillForm(res.data);                  // isi form lewat .val()
        $('#cari-id').val(res.data.id);
        showNotif('success', 'Data mahasiswa ditemukan. Silakan ubah lalu klik "Simpan Perubahan".');
        $('#mhs-nim').focus();
      } else {
        emptyForm();
        showNotif('danger', res.message);
      }
    })
    .fail(function (xhr, textStatus) {
      emptyForm();
      showNotif('danger', errorMessage(xhr, textStatus));   // termasuk "Data mahasiswa tidak ditemukan" (404)
    })
    .always(function () { setLoading($btn, false); });
  }

  $('#form-cari').on('submit', function (e) {   // Enter / klik Cari
    e.preventDefault();                          // cegah submit biasa (halaman tidak reload)
    cariMahasiswa($('#cari-id').val());
  });

  // Tombol pencarian di setiap baris tabel: muat ke form di atas
  $('#tabel-mahasiswa').on('click', '.btn-muat', function () {
    var id = $(this).data('id');
    $('#cari-id').val(id);
    $('html, body').animate({ scrollTop: $('#card-ajax').offset().top - 80 }, 250);
    cariMahasiswa(id);
  });

  // ---------- C. UPDATE: AJAX POST -> JSON ----------
  function validasiClient(d) {
    var err = {};
    if (!/^\d+$/.test(d.id))     { err.id = 'Cari data mahasiswa terlebih dahulu.'; }
    if (d.nim === '')            { err.nim = 'NPM tidak boleh kosong.'; }
    if (d.nama === '')           { err.nama = 'Nama lengkap tidak boleh kosong.'; }
    if (d.email === '')          { err.email = 'Email tidak boleh kosong.'; }
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(d.email)) { err.email = 'Format email tidak valid.'; }
    return err;
  }

  function tampilkanError(err) {
    var first = null;
    $.each(err, function (field, msg) {
      if (field === 'id') { return; }
      $('#mhs-' + field).addClass('is-invalid');
      $('#err-' + field).text(msg);
      if (!first) { first = field; }
    });
    if (first) { $('#mhs-' + first).focus(); }
  }

  $('#form-mahasiswa').on('submit', function (e) {
    e.preventDefault();                          // cegah submit biasa (halaman tidak reload)
    clearFieldErrors();

    var payload = {
      id:    $.trim($('#mhs-id').val()),
      nim:   $.trim($('#mhs-nim').val()),
      nama:  $.trim($('#mhs-nama').val()),
      email: $.trim($('#mhs-email').val())
    };

    var err = validasiClient(payload);
    if (!$.isEmptyObject(err)) {
      tampilkanError(err);
      var firstMsg = err.id || err.nim || err.nama || err.email;
      return showNotif('danger', firstMsg);
    }

    var $btn = $('#btn-simpan');
    setLoading($btn, true, 'Menyimpan...');

    $.ajax({
      url: URL_UPDATE,
      type: 'POST',
      data: payload,
      dataType: 'json'
    })
    .done(function (res) {
      if (res.status) {
        fillForm(res.data);                       // tampilkan nilai yang benar-benar tersimpan
        showNotif('success', res.message);
        // Sinkronkan baris pada tabel tanpa reload
        var $row = $('#row-' + res.data.id);
        $row.find('[data-col="nim"]').text(res.data.nim);
        $row.find('[data-col="nama"]').text(res.data.nama);
        $row.find('[data-col="email"]').text(res.data.email);
      } else {
        showNotif('danger', res.message);
      }
    })
    .fail(function (xhr, textStatus) {
      if (xhr.responseJSON && xhr.responseJSON.errors) { tampilkanError(xhr.responseJSON.errors); }
      showNotif('danger', errorMessage(xhr, textStatus));
    })
    .always(function () { setLoading($btn, false); });
  });

  $('#btn-reset').on('click', function () {
    $('#cari-id').val('');
    $notif.empty();
    emptyForm();
    $('#cari-id').focus();
  });

  // Kondisi awal: form terkunci sampai ada data hasil pencarian
  emptyForm();
});
</script>
