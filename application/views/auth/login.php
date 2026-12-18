<?php
$mode  = isset($mode) ? $mode : 'login';      // login | register | forgot | reset
$token = isset($token) ? $token : '';

$titles = array(
    'login'    => 'Login Mahasiswa',
    'register' => 'Buat Akun Baru',
    'forgot'   => 'Lupa Password',
    'reset'    => 'Buat Password Baru',
);

$fv   = $this->form_validation;
$errs = array(
    'username' => $fv->error('username'),
    'password' => $fv->error('password'),
    'passconf' => $fv->error('passconf'),
);
$old = html_escape($this->input->post('username'));

// Error & nilai lama hanya ditampilkan pada panel yang sedang aktif
$E = function ($panel, $field) use ($mode, $errs) { return $mode === $panel ? $errs[$field] : ''; };
$V = function ($panel) use ($mode, $old)          { return $mode === $panel ? $old : ''; };

$csrf = '<input type="hidden" name="'.$this->security->get_csrf_token_name().'" value="'.$this->security->get_csrf_hash().'">';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($titles[$mode]) ?> | Unique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="login-page">

    <div class="card login-card">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <i class="bi bi-mortarboard-fill text-primary" style="font-size: 3rem;"></i>
                <h3 class="fw-bold mt-2 text-primary">Unique</h3>
                <p class="text-muted mb-0" id="panel-subtitle"><?= html_escape($titles[$mode]) ?></p>
            </div>

            <?php if ($msg = $this->session->flashdata('success')): ?>
                <div class="alert alert-success"><?= html_escape($msg) ?></div>
            <?php endif; ?>

            <?php if ($msg = $this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?= html_escape($msg) ?></div>
            <?php endif; ?>

            <?php if ($link = $this->session->flashdata('reset_link')): ?>
                <div class="alert alert-info">
                    <strong>Tautan reset password (berlaku 1 jam):</strong><br>
                    <a href="<?= html_escape($link) ?>" class="text-break"><?= html_escape($link) ?></a>
                </div>
            <?php endif; ?>

            <!-- ================= LOGIN ================= -->
            <div data-panel-id="login" class="<?= $mode === 'login' ? '' : 'd-none' ?>">
                <form action="<?= site_url('auth/login') ?>" method="post" novalidate>
                    <?= $csrf ?>
                    <div class="mb-3">
                        <label class="form-label" for="login-username">Username</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" id="login-username" name="username" autocomplete="username"
                                   class="form-control <?= $E('login', 'username') ? 'is-invalid' : '' ?>"
                                   placeholder="Masukkan username" value="<?= $V('login') ?>">
                            <div class="invalid-feedback"><?= $E('login', 'username') ?></div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label" for="login-password">Password</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" id="login-password" name="password" autocomplete="current-password"
                                   class="form-control <?= $E('login', 'password') ? 'is-invalid' : '' ?>"
                                   placeholder="Masukkan password">
                            <div class="invalid-feedback"><?= $E('login', 'password') ?></div>
                        </div>
                    </div>

                    <div class="text-end mb-4">
                        <a href="<?= site_url('auth/forgot') ?>" data-show="forgot" class="small">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </button>
                </form>

                <p class="text-center small mt-4 mb-0">
                    Belum punya akun?
                    <a href="<?= site_url('auth/register') ?>" data-show="register">Buat akun</a>
                </p>
            </div>

            <!-- ================= REGISTER ================= -->
            <div data-panel-id="register" class="<?= $mode === 'register' ? '' : 'd-none' ?>">
                <form action="<?= site_url('auth/register') ?>" method="post" novalidate>
                    <?= $csrf ?>
                    <div class="mb-3">
                        <label class="form-label" for="reg-username">Username</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" id="reg-username" name="username" autocomplete="username"
                                   class="form-control <?= $E('register', 'username') ? 'is-invalid' : '' ?>"
                                   placeholder="Buat username" value="<?= $V('register') ?>">
                            <div class="invalid-feedback"><?= $E('register', 'username') ?></div>
                        </div>
                        <div class="form-text">4-20 karakter: huruf, angka, _ atau -.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="reg-password">Password</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" id="reg-password" name="password" autocomplete="new-password"
                                   class="form-control <?= $E('register', 'password') ? 'is-invalid' : '' ?>"
                                   placeholder="Minimal 8 karakter">
                            <div class="invalid-feedback"><?= $E('register', 'password') ?></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="reg-passconf">Konfirmasi password</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" id="reg-passconf" name="passconf" autocomplete="new-password"
                                   class="form-control <?= $E('register', 'passconf') ? 'is-invalid' : '' ?>"
                                   placeholder="Ulangi password">
                            <div class="invalid-feedback"><?= $E('register', 'passconf') ?></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-person-plus me-1"></i> Buat akun
                    </button>
                </form>

                <p class="text-center small mt-4 mb-0">
                    Sudah punya akun?
                    <a href="<?= site_url('auth/login') ?>" data-show="login">Login</a>
                </p>
            </div>

            <!-- ================= LUPA PASSWORD ================= -->
            <div data-panel-id="forgot" class="<?= $mode === 'forgot' ? '' : 'd-none' ?>">
                <p class="text-muted small">Masukkan username Anda untuk membuat tautan reset password.</p>
                <form action="<?= site_url('auth/forgot') ?>" method="post" novalidate>
                    <?= $csrf ?>
                    <div class="mb-4">
                        <label class="form-label" for="forgot-username">Username</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" id="forgot-username" name="username" autocomplete="username"
                                   class="form-control <?= $E('forgot', 'username') ? 'is-invalid' : '' ?>"
                                   placeholder="Masukkan username" value="<?= $V('forgot') ?>">
                            <div class="invalid-feedback"><?= $E('forgot', 'username') ?></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-envelope-paper me-1"></i> Buat tautan reset
                    </button>
                </form>

                <p class="text-center small mt-4 mb-0">
                    <a href="<?= site_url('auth/login') ?>" data-show="login">Kembali ke login</a>
                </p>
            </div>

            <!-- ================= PASSWORD BARU (hanya dari tautan reset) ================= -->
            <?php if ($mode === 'reset'): ?>
            <div data-panel-id="reset">
                <form action="<?= site_url('auth/reset/'.$token) ?>" method="post" novalidate>
                    <?= $csrf ?>
                    <div class="mb-3">
                        <label class="form-label" for="reset-password">Password baru</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" id="reset-password" name="password" autocomplete="new-password"
                                   class="form-control <?= $E('reset', 'password') ? 'is-invalid' : '' ?>"
                                   placeholder="Minimal 8 karakter">
                            <div class="invalid-feedback"><?= $E('reset', 'password') ?></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="reset-passconf">Konfirmasi password</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" id="reset-passconf" name="passconf" autocomplete="new-password"
                                   class="form-control <?= $E('reset', 'passconf') ? 'is-invalid' : '' ?>"
                                   placeholder="Ulangi password baru">
                            <div class="invalid-feedback"><?= $E('reset', 'passconf') ?></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Simpan password baru
                    </button>
                </form>
            </div>
            <?php endif; ?>

        </div>
    </div>

<script>
(function () {
    var titles   = <?= json_encode($titles) ?>;
    var panels   = document.querySelectorAll('[data-panel-id]');
    var subtitle = document.getElementById('panel-subtitle');

    function showPanel(name) {
        panels.forEach(function (p) {
            p.classList.toggle('d-none', p.getAttribute('data-panel-id') !== name);
        });
        subtitle.textContent = titles[name];
        document.title = titles[name] + ' | Unique';
        var first = document.querySelector('[data-panel-id="' + name + '"] input:not([type=hidden])');
        if (first) first.focus();
    }

    document.querySelectorAll('[data-show]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            e.preventDefault();
            showPanel(a.getAttribute('data-show'));
        });
    });
})();
</script>
</body>
</html>