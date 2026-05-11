<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card" style="background:linear-gradient(135deg,#4f46e5,#7c3aed)">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                    <i class="fas fa-users text-white"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold text-white"><?= $total_users ?></div>
                    <div class="small text-white-50">Total User</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card" style="background:linear-gradient(135deg,#0ea5e9,#0284c7)">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:rgba(255,255,255,.2)">
                    <i class="fas fa-id-card text-white"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold text-white"><?= $total_employees ?></div>
                    <div class="small text-white-50">Total Pegawai</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-1">
            <div class="stat-icon" style="background:#ede9fe;color:#4f46e5;width:48px;height:48px;border-radius:12px;font-size:1.2rem">
                <i class="fas fa-home"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">Selamat Datang, <?= esc(session('user')['name'] ?? '') ?>!</h5>
                <small class="text-muted">Anda login sebagai <strong><?= esc(ucfirst(session('user')['role'] ?? '')) ?></strong></small>
            </div>
        </div>
        <hr>
        <p class="text-muted mb-3">Gunakan menu di sebelah kiri untuk mengelola data. Akses cepat:</p>
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?= site_url('users') ?>" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-users me-1"></i> Manajemen User
            </a>
            <a href="<?= site_url('employees') ?>" class="btn btn-outline-info btn-sm">
                <i class="fas fa-id-card me-1"></i> Manajemen Pegawai
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
