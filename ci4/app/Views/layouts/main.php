<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Management User') ?> — Management User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1e1b4b;
            --sidebar-hover: #312e81;
            --sidebar-active: #4f46e5;
            --topbar-height: 60px;
        }

        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }

        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: all .3s;
        }

        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            padding: 0 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .sidebar-brand span {
            font-size: 1.1rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: .5px;
        }

        .sidebar-brand i { color: #a5b4fc; font-size: 1.4rem; margin-right: .6rem; }

        .nav-label {
            font-size: .68rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(255,255,255,.35);
            padding: 1.2rem 1.25rem .4rem;
            font-weight: 600;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,.75);
            padding: .65rem 1.25rem;
            border-radius: 8px;
            margin: 2px .5rem;
            font-size: .9rem;
            transition: all .2s;
        }

        .sidebar .nav-link i { width: 22px; margin-right: .5rem; opacity: .85; }
        .sidebar .nav-link:hover { background: var(--sidebar-hover); color: #fff; }
        .sidebar .nav-link.active { background: var(--sidebar-active); color: #fff; font-weight: 600; }

        #content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #topbar {
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }

        .page-content { padding: 1.75rem; flex: 1; }

        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,.08); border-radius: 12px; }
        .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; border-radius: 12px 12px 0 0 !important; padding: .9rem 1.25rem; }

        .table th { font-size: .8rem; text-transform: uppercase; letter-spacing: .5px; color: #64748b; font-weight: 600; border-top: none; }
        .table td { vertical-align: middle; color: #374151; }
        .table tbody tr:hover { background: #f8fafc; }

        .badge-role { font-size: .75rem; padding: .35em .65em; border-radius: 6px; }

        .avatar-sm { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        .avatar-placeholder { width: 40px; height: 40px; border-radius: 50%; background: #e0e7ff; display: flex; align-items: center; justify-content: center; color: #4f46e5; font-size: 1rem; }

        .stat-card { border-radius: 16px; padding: 1.5rem; border: none; }
        .stat-icon { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
    </style>
</head>
<body>

<div id="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-layer-group"></i>
        <span>Management User</span>
    </div>
    <div class="pt-2">
        <div class="nav-label">Menu</div>
        <nav class="nav flex-column">
            <a href="<?= site_url('dashboard') ?>" class="nav-link <?= (uri_string() === 'dashboard') ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </nav>
        <div class="nav-label">Manajemen</div>
        <nav class="nav flex-column">
            <a href="<?= site_url('users') ?>" class="nav-link <?= (str_starts_with(uri_string(), 'users')) ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Manajemen User
            </a>
            <a href="<?= site_url('employees') ?>" class="nav-link <?= (str_starts_with(uri_string(), 'employees')) ? 'active' : '' ?>">
                <i class="fas fa-id-card"></i> Manajemen Pegawai
            </a>
        </nav>
    </div>

    <div class="position-absolute bottom-0 w-100 p-3" style="border-top:1px solid rgba(255,255,255,.1)">
        <div class="d-flex align-items-center gap-2">
            <div class="avatar-placeholder flex-shrink-0" style="background:rgba(255,255,255,.1);color:#a5b4fc">
                <i class="fas fa-user"></i>
            </div>
            <div class="overflow-hidden">
                <div style="color:#fff;font-size:.85rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    <?= esc(session('user')['name'] ?? 'User') ?>
                </div>
                <div style="color:rgba(255,255,255,.45);font-size:.75rem;">
                    <?= esc(ucfirst(session('user')['role'] ?? '')) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="content">
    <div id="topbar">
        <div class="me-auto">
            <h6 class="mb-0 fw-semibold text-dark"><?= esc($title ?? '') ?></h6>
        </div>
        <a href="<?= site_url('logout') ?>" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1" onclick="return confirm('Yakin ingin logout?')">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <div class="page-content">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="fas fa-check-circle"></i>
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
