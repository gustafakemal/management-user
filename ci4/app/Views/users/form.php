<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-user-<?= $user ? 'edit' : 'plus' ?> text-primary"></i>
                <h6 class="mb-0 fw-semibold"><?= esc($title) ?></h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= $action ?>" method="POST">

                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name"
                               value="<?= esc(old('name', $user['name'] ?? '')) ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username"
                                   value="<?= esc(old('username', $user['username'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email"
                                   value="<?= esc(old('email', $user['email'] ?? '')) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">
                            Password <?= $user ? '<span class="text-muted fw-normal small">(kosongkan jika tidak diubah)</span>' : '<span class="text-danger">*</span>' ?>
                        </label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="password" id="passInput"
                                   <?= !$user ? 'required' : '' ?> minlength="6">
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePass()">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        <?php if (!$user): ?>
                        <div class="form-text">Minimal 6 karakter.</div>
                        <?php endif; ?>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Role <span class="text-danger">*</span></label>
                            <select class="form-select" name="role" required>
                                <option value="staff" <?= (old('role', $user['role'] ?? '') === 'staff') ? 'selected' : '' ?>>Staff</option>
                                <option value="admin" <?= (old('role', $user['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </div>
                        <?php if ($user): ?>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Status</label>
                            <select class="form-select" name="is_active">
                                <option value="1" <?= ($user['is_active'] == 1) ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= ($user['is_active'] == 0) ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i> Simpan
                        </button>
                        <a href="<?= site_url('users') ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePass() {
    const i = document.getElementById('passInput');
    const e = document.getElementById('eyeIcon');
    if (i.type === 'password') { i.type = 'text'; e.classList.replace('fa-eye','fa-eye-slash'); }
    else { i.type = 'password'; e.classList.replace('fa-eye-slash','fa-eye'); }
}
</script>

<?= $this->endSection() ?>
