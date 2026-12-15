<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? APP_NAME ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <script>
        window.BASE_URL = "<?= BASE_URL ?>";
    </script>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-uppercase d-flex align-items-center" href="<?= BASE_URL ?>">
                <i class="fas fa-wrench text-warning me-2 fs-4"></i>
                <span><?= APP_NAME ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>"><i class="fas fa-home me-1"></i> Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/booking"><i class="fas fa-calendar-plus me-1 text-info"></i> Booking Online</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/booking/queue"><i class="fas fa-tv me-1 text-warning"></i> Cek Antrean Live</a>
                    </li>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['user_role'] === 'admin'): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-warning fw-semibold" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-cogs me-1"></i> Menu Admin
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
                                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/queue"><i class="fas fa-users-cog me-2"></i> Manajemen Antrean</a></li>
                                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/workorder"><i class="fas fa-clipboard-list me-2"></i> Work Order (SPK)</a></li>
                                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/customers"><i class="fas fa-address-book me-2"></i> Data Pelanggan & Kendaraan</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/sparepart"><i class="fas fa-boxes me-2"></i> Spare Part & Stok</a></li>
                                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/sparepart/mutation"><i class="fas fa-exchange-alt me-2"></i> Mutasi Masuk/Keluar</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/report"><i class="fas fa-chart-line me-2"></i> Laporan Keuangan</a></li>
                                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/report/history"><i class="fas fa-history me-2"></i> Riwayat Transaksi</a></li>
                                </ul>
                            </li>
                        <?php elseif ($_SESSION['user_role'] === 'mechanic'): ?>
                            <li class="nav-item">
                                <a class="nav-link text-warning fw-semibold" href="<?= BASE_URL ?>/mechanic">
                                    <i class="fas fa-user-shield me-1"></i> Tugas Mekanik
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item me-3 text-light small">
                            <span class="badge bg-secondary me-1 text-uppercase"><?= $_SESSION['user_role'] ?></span>
                            Halo, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-danger btn-sm" href="<?= BASE_URL ?>/auth/logout">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/auth/login">
                                <i class="fas fa-lock me-1"></i> Login Petugas / Mekanik
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            <!-- Flash Message Alerts -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
