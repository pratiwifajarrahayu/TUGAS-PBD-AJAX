<aside id="sidebar" class="sidebar bg-primary text-white">
    <div class="sidebar-header p-3 border-bottom border-primary-subtle">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-grid-1x2-fill me-2"></i>Menu Utama</h6>
    </div>

    <nav class="nav flex-column p-2">
        <a class="nav-link <?= ($active_menu == 'dashboard') ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <a class="nav-link <?= ($active_menu == 'mahasiswa') ? 'active' : '' ?>" href="<?= site_url('mahasiswa') ?>">
            <i class="bi bi-people-fill me-2"></i> Mahasiswa
        </a>

        <a class="nav-link <?= ($active_menu == 'matakuliah') ? 'active' : '' ?>" href="<?= site_url('matakuliah') ?>">
            <i class="bi bi-book me-2"></i> Mata Kuliah
        </a>

        <a class="nav-link <?= ($active_menu == 'jadwal') ? 'active' : '' ?>" href="<?= site_url('jadwal') ?>">
            <i class="bi bi-calendar-check me-2"></i> Jadwal
        </a>

        <a class="nav-link <?= ($active_menu == 'laporan') ? 'active' : '' ?>" href="<?= site_url('laporan') ?>">
            <i class="bi bi-bar-chart-line me-2"></i> Laporan
        </a>

        <hr class="border-primary-subtle my-2">

        <a class="nav-link <?= ($active_menu == 'profil') ? 'active' : '' ?>" href="<?= site_url('profil') ?>">
            <i class="bi bi-person-circle me-2"></i> Profil Saya
        </a>

        <a class="nav-link" href="<?= site_url('auth/logout') ?>">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </nav>
</aside>