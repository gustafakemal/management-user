<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-semibold"><i class="fas fa-users me-2 text-primary"></i>Daftar User</h6>
        <?php if (session('user')['role'] === 'admin'): ?>
        <a href="<?= site_url('users/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah User
        </a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <?php if (session('user')['role'] === 'admin'): ?>
                        <th width="120">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x d-block mb-2"></i> Belum ada data user
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($users as $i => $u): ?>
                    <tr>
                        <td class="text-muted small"><?= $i + 1 ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-placeholder">
                                    <i class="fas fa-user" style="font-size:.8rem"></i>
                                </div>
                                <span class="fw-medium"><?= esc($u['name']) ?></span>
                            </div>
                        </td>
                        <td><code><?= esc($u['username']) ?></code></td>
                        <td class="text-muted small"><?= esc($u['email']) ?></td>
                        <td>
                            <?php if ($u['role'] === 'admin'): ?>
                                <span class="badge bg-danger badge-role">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-secondary badge-role">Staff</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u['is_active']): ?>
                                <span class="badge bg-success badge-role">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark badge-role">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        <?php if (session('user')['role'] === 'admin'): ?>
                        <td>
                            <a href="<?= site_url('users/edit/' . $u['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <a href="<?= site_url('users/delete/' . $u['id']) ?>" class="btn btn-sm btn-outline-danger" title="Hapus"
                               onclick="return confirm('Hapus user <?= esc($u['name']) ?>?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white text-muted small py-2 px-3">
        Total: <strong><?= count($users) ?></strong> user
    </div>
</div>

<?= $this->endSection() ?>
