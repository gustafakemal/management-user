<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-id-card text-info"></i>
                <h6 class="mb-0 fw-semibold"><?= esc($title) ?></h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= $action ?>" method="POST" enctype="multipart/form-data">

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium">ID Pegawai <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="employee_id"
                                   value="<?= esc(old('employee_id', $employee['employee_id'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name"
                                   value="<?= esc(old('name', $employee['name'] ?? '')) ?>" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" name="gender" required>
                                <option value="">-- Pilih --</option>
                                <option value="male" <?= (old('gender', $employee['gender'] ?? '') === 'male') ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="female" <?= (old('gender', $employee['gender'] ?? '') === 'female') ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="birth_date"
                                   value="<?= esc(old('birth_date', $employee['birth_date'] ?? '')) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Telepon</label>
                            <input type="text" class="form-control" name="phone"
                                   value="<?= esc(old('phone', $employee['phone'] ?? '')) ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Departemen</label>
                            <input type="text" class="form-control" name="department"
                                   value="<?= esc(old('department', $employee['department'] ?? '')) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Jabatan</label>
                            <input type="text" class="form-control" name="position"
                                   value="<?= esc(old('position', $employee['position'] ?? '')) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Alamat</label>
                        <textarea class="form-control" name="address" rows="2"><?= esc(old('address', $employee['address'] ?? '')) ?></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Tanggal Masuk</label>
                            <input type="date" class="form-control" name="join_date"
                                   value="<?= esc(old('join_date', $employee['join_date'] ?? '')) ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-medium">
                                Foto <?= $employee ? '<span class="text-muted fw-normal small">(kosongkan jika tidak diubah)</span>' : '' ?>
                            </label>
                            <input type="file" class="form-control" name="photo" id="photoInput"
                                   accept=".jpg,.jpeg" <?= !$employee ? 'required' : '' ?> onchange="previewPhoto(this)">
                            <div class="form-text">Format: JPG/JPEG. Maksimal 300KB.</div>
                        </div>
                    </div>

                    <div class="mb-4" id="photoPreviewWrap" style="<?= ($employee && $employee['photo']) ? '' : 'display:none' ?>">
                        <?php
                        $apiBase = getenv('API_URL') ? str_replace('/api','',getenv('API_URL')) : 'http://localhost:3000';
                        ?>
                        <label class="form-label fw-medium">Preview Foto</label>
                        <div>
                            <img id="photoPreview"
                                 src="<?= ($employee && $employee['photo']) ? $apiBase . '/uploads/' . esc($employee['photo']) : '' ?>"
                                 alt="Preview" style="width:100px;height:100px;object-fit:cover;border-radius:10px;border:2px solid #e2e8f0">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i> Simpan
                        </button>
                        <a href="<?= site_url('employees') ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewPhoto(input) {
    const wrap = document.getElementById('photoPreviewWrap');
    const img  = document.getElementById('photoPreview');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (file.size > 300 * 1024) {
            alert('Ukuran file melebihi batas 300KB!');
            input.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = e => { img.src = e.target.result; wrap.style.display = ''; };
        reader.readAsDataURL(file);
    }
}
</script>

<?= $this->endSection() ?>
