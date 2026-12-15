<?php require_once '../app/views/layouts/header.php'; ?>

<div class="row justify-content-center my-5">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-tools fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Login Petugas</h3>
                    <p class="text-secondary small">Masuk untuk akses sistem Admin dan Mekanik</p>
                </div>

                <form action="<?= BASE_URL ?>/auth/doLogin" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" name="username" class="form-control" placeholder="Contoh: admin atau budi_mekanik" required autofocus>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
                        <i class="fas fa-sign-in-alt me-1"></i> Masuk ke Sistem
                    </button>
                </form>

                <div class="mt-4 pt-3 border-top text-center text-muted small">
                    <div><strong>Akun Demo Bawaan:</strong></div>
                    <div>Admin: <code>admin</code> | Pass: <code>admin123</code></div>
                    <div>Mekanik: <code>budi_mekanik</code> | Pass: <code>admin123</code></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
