<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Management User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4f46e5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,.25);
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #1e1b4b, #4f46e5);
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .login-logo {
            width: 64px; height: 64px;
            background: rgba(255,255,255,.15);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.8rem;
            color: #fff;
        }

        .login-body { padding: 2rem; }

        .form-floating label { color: #94a3b8; font-size: .9rem; }
        .form-control:focus { border-color: #4f46e5; box-shadow: 0 0 0 .2rem rgba(79,70,229,.15); }

        .btn-login {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 10px;
            padding: .75rem;
            font-weight: 600;
            font-size: .95rem;
            letter-spacing: .3px;
        }

        .btn-login:hover { background: linear-gradient(135deg, #4338ca, #6d28d9); transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <div class="login-logo">
            <i class="fas fa-layer-group"></i>
        </div>
        <h4 class="text-white mb-1 fw-bold">Management User</h4>
        <p class="text-white-50 mb-0 small">Silakan masuk untuk melanjutkan</p>
    </div>

    <div class="login-body">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-3 py-2" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <small><?= esc(session()->getFlashdata('error')) ?></small>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success d-flex align-items-center gap-2 mb-3 py-2" role="alert">
                <i class="fas fa-check-circle"></i>
                <small><?= esc(session()->getFlashdata('success')) ?></small>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('login') ?>" method="POST">

            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="username" name="username"
                       placeholder="Username" value="<?= esc(old('username')) ?>" required autofocus>
                <label for="username"><i class="fas fa-user me-1"></i> Username / Email</label>
            </div>

            <div class="form-floating mb-4 position-relative">
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Password" required>
                <label for="password"><i class="fas fa-lock me-1"></i> Password</label>
                <button type="button" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2 text-secondary"
                        style="z-index:10;background:none;border:none" onclick="togglePass()">
                    <i class="fas fa-eye" id="eyeIcon"></i>
                </button>
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100 text-white">
                <i class="fas fa-sign-in-alt me-2"></i> Masuk
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>
