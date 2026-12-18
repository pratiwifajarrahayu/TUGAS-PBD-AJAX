<?php $this->load->view('partials/header'); ?>

<?php $this->load->view('partials/navbar'); ?>

<div class="wrapper">
    <?php $this->load->view('partials/sidebar'); ?>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1 fw-bold text-primary"><?= $title ?? 'Dashboard' ?></h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?= $title ?? 'Dashboard' ?></li>
                        </ol>
                    </nav>
                </div>
            </div>

            <!-- Flash Message -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Dynamic Page Content -->
            <?php $this->load->view($page); ?>
        </div>
    </main>
</div>

<?php $this->load->view('partials/footer'); ?>
