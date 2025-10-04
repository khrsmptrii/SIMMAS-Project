<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #8bb3dcff, #51cbddff);
            min-height: 100vh;
        }
        .login-card {
            border-radius: 1rem;
        }
        .login-header {
            text-align: center;
        }
        .form-control-lg {
            border-radius: 0.5rem;
        }
        .btn-custom {
            border-radius: 0.5rem;
            font-weight: 600;
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center">
<div class="card shadow-lg p-4 login-card bg-white" style="width: 380px;">
    <div class="login-header mb-4">
        <i class="bi bi-person-circle display-1 text-primary"></i>
        <h4 class="mt-3">SIMMAS</h4>
        <p class="text-muted small">Silakan login untuk melanjutkan</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('/login') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label fw-semibold">Email / Username</label>
            <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="text" name="email" class="form-control" placeholder="Masukkan email atau username" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100 btn-custom">
            <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </button>
    </form>

    <div class="text-center mt-3">
        <p class="mb-1 text-muted">Belum punya akun?</p>
        <a href="<?= base_url('/daftar') ?>" class="fw-semibold">Daftar di sini</a>
    </div>
    <p class="text-center text-muted mt-3">&copy; <?= date('Y') ?> Sistem Manajemen Magang</p>
</div>


</body>

</html>
