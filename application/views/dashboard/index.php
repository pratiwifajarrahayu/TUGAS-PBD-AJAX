<div class="page-head">
  <h1 class="h3 fw-bold text-maroon mb-1">Dashboard</h1>
  <p class="text-muted mb-0">
    Halo, <strong><?= html_escape($user_name) ?></strong> (<?= html_escape($user_email) ?>).
  </p>
</div>

<div class="row g-3 mb-4">
  <?php
  $cards = array(
      array($total, 'Mahasiswa',        'bi-people'),
      array($prodi, 'Program studi',    'bi-mortarboard'),
      array($kelas, 'Semester',         'bi-calendar3'),
      array($aktif, 'Mahasiswa aktif',  'bi-person-check'),
  );
  foreach ($cards as $c): ?>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card stat-card h-100">
        <div class="card-body d-flex align-items-center justify-content-between">
          <div>
            <div class="stat-number"><?= (int) $c[0] ?></div>
            <div class="text-muted"><?= $c[1] ?></div>
          </div>
          <i class="bi <?= $c[2] ?> stat-icon"></i>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span class="fw-semibold">Mahasiswa terbaru</span>
    <a href="<?= site_url('mahasiswa') ?>" class="btn btn-sm btn-outline-maroon">Lihat semua</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr><th>NIM</th><th>Nama</th><th class="d-none d-md-table-cell">Prodi</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php if (empty($latest)): ?>
          <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data. <a href="<?= site_url('mahasiswa/tambah') ?>">Tambah mahasiswa</a></td></tr>
        <?php endif; ?>
        <?php foreach ($latest as $row): ?>
          <tr>
            <td><?= html_escape($row->nim) ?></td>
            <td><?= html_escape($row->nama) ?></td>
            <td class="d-none d-md-table-cell"><?= html_escape($row->prodi) ?></td>
            <td><?= status_badge($row->status) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="callout">
  <strong>Patokan:</strong> satu container per halaman, row di dalamnya, lalu column di dalam row.
</div>