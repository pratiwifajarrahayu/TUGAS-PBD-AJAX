<!-- Card Statistik (minimal 3) -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary rounded-3 me-3">
                    <i class="bi bi-people-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small">Total Mahasiswa</h6>
                    <h3 class="mb-0 fw-bold text-primary"><?= $total_mahasiswa ?? 128 ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success rounded-3 me-3">
                    <i class="bi bi-person-check-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small">Status Aktif</h6>
                    <h3 class="mb-0 fw-bold text-success"><?= $aktif ?? 97 ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning rounded-3 me-3">
                    <i class="bi bi-pause-circle-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small">Cuti</h6>
                    <h3 class="mb-0 fw-bold text-warning"><?= $cuti ?? 18 ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info rounded-3 me-3">
                    <i class="bi bi-mortarboard-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small">Lulus</h6>
                    <h3 class="mb-0 fw-bold text-info"><?= $lulus ?? 13 ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>
