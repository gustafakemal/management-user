<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-semibold"><i class="fas fa-id-card me-2 text-info"></i>Daftar Pegawai</h6>
        <a href="<?= site_url('employees/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Pegawai
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Foto</th>
                        <th>ID Pegawai</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        <th>Telepon</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x d-block mb-2"></i> Belum ada data pegawai
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($employees as $i => $e): ?>
                    <tr>
                        <td class="text-muted small"><?= $i + 1 ?></td>
                        <td>
                            <?php if ($e['photo']): ?>
                                <img src="<?= getenv('API_URL') ? str_replace('/api','',getenv('API_URL')) : 'http://localhost:3000' ?>/uploads/<?= esc($e['photo']) ?>"
                                     class="avatar-sm" alt="Foto <?= esc($e['name']) ?>">
                            <?php else: ?>
                                <div class="avatar-placeholder">
                                    <i class="fas fa-user" style="font-size:.8rem"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><code><?= esc($e['employee_id']) ?></code></td>
                        <td class="fw-medium"><?= esc($e['name']) ?></td>
                        <td>
                            <?php if ($e['gender'] === 'male'): ?>
                                <span class="badge bg-primary badge-role"><i class="fas fa-mars me-1"></i>Laki-laki</span>
                            <?php else: ?>
                                <span class="badge bg-pink badge-role" style="background:#ec4899!important"><i class="fas fa-venus me-1"></i>Perempuan</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted"><?= esc($e['department'] ?: '-') ?></td>
                        <td class="text-muted"><?= esc($e['position'] ?: '-') ?></td>
                        <td class="text-muted small"><?= esc($e['phone'] ?: '-') ?></td>
                        <td>
                            <a href="<?= site_url('employees/edit/' . $e['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <a href="<?= site_url('employees/delete/' . $e['id']) ?>" class="btn btn-sm btn-outline-danger" title="Hapus"
                               onclick="return confirm('Hapus pegawai <?= esc($e['name']) ?>?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white text-muted small py-2 px-3">
        Total: <strong><?= count($employees) ?></strong> pegawai
    </div>
</div>

<?= $this->endSection() ?>
