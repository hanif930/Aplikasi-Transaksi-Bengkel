<?php require_once '../app/views/layouts/header.php'; ?>

<!-- Hero Section -->
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm border border-light">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <span class="badge bg-primary px-3 py-2 mb-3"><i class="fas fa-star me-1 text-warning"></i> Solusi Servis Kendaraan Terpercaya</span>
            <h1 class="display-5 fw-bold text-dark">Perawatan Maksimal untuk Performa Mobil & Motor Anda</h1>
            <p class="col-md-11 fs-5 text-secondary mt-3">
                Booking servis online tanpa perlu antre lama di bengkel. Pantau status pengerjaan mobil Anda secara <strong>Real-Time</strong> dari smartphone.
            </p>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="<?= BASE_URL ?>/booking" class="btn btn-primary btn-lg px-4 shadow">
                    <i class="fas fa-calendar-check me-2"></i> Booking Servis Sekarang
                </a>
                <a href="<?= BASE_URL ?>/booking/queue" class="btn btn-outline-dark btn-lg px-4">
                    <i class="fas fa-tv me-2"></i> Pantau Antrean Real-Time
                </a>
            </div>
        </div>
        <div class="col-lg-5 text-center d-none d-lg-block">
            <div class="p-4 bg-light rounded-4 border text-center shadow-sm">
                <i class="fas fa-car-crash text-primary fa-5x mb-3"></i>
                <h4 class="fw-bold">Antrean Hari Ini</h4>
                <div class="display-4 fw-bold text-success my-2">
                    <?= count(array_filter($todayQueue, fn($q) => $q['status'] !== 'completed')) ?>
                </div>
                <p class="text-muted small mb-0">Kendaraan sedang dalam pengerjaan / antrean</p>
            </div>
        </div>
    </div>
</div>

<!-- Katalog Layanan & Estimasi Harga -->
<div class="row mb-5">
    <div class="col-12 text-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-tags text-primary me-2"></i> Katalog Layanan & Harga</h2>
        <p class="text-secondary">Pilihan paket servis berkala, perbaikan mesin, AC, dan kaki-kaki dengan tarif transparan</p>
    </div>

    <?php if (empty($services)): ?>
        <div class="col-12 text-center py-4 text-muted">Belum ada katalog layanan terdaftar.</div>
    <?php else: ?>
        <?php foreach ($services as $svc): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 card-hover border-top border-4 border-primary">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-secondary"><?= htmlspecialchars($svc['category']) ?></span>
                            <span class="badge bg-light text-muted border"><i class="far fa-clock me-1"></i>~<?= $svc['estimated_time'] ?> Menit</span>
                        </div>
                        <h5 class="card-title fw-bold text-dark mt-2"><?= htmlspecialchars($svc['name']) ?></h5>
                        <p class="card-text text-secondary small flex-grow-1">
                            <?= htmlspecialchars($svc['description'] ?? 'Pemeriksaan dan pengerjaan berstandar bengkel resmi.') ?>
                        </p>
                        <div class="border-top pt-3 mt-2 d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Estimasi Biaya Jasa:</small>
                                <strong class="fs-5 text-primary"><?= formatRupiah($svc['price']) ?></strong>
                            </div>
                            <a href="<?= BASE_URL ?>/booking" class="btn btn-outline-primary btn-sm">
                                Pilih <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Preview Status Antrean Live Hari Ini -->
<div class="card shadow-sm border-0 mb-5">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold"><i class="fas fa-broadcast-tower text-danger me-2"></i> Papan Live Antrean Servis Hari Ini</h5>
        <a href="<?= BASE_URL ?>/booking/queue" class="btn btn-warning btn-sm fw-semibold">
            <i class="fas fa-external-link-alt me-1"></i> Buka Layar Penuh
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($todayQueue)): ?>
            <div class="text-center py-4 text-muted">
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <p>Belum ada antrean kendaraan pada hari ini.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Antre</th>
                            <th>No. Polisi</th>
                            <th>Tipe Kendaraan</th>
                            <th>Layanan</th>
                            <th>Status Pengerjaan</th>
                            <th>Mekanik</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($todayQueue, 0, 5) as $q): ?>
                            <tr>
                                <td><span class="badge bg-dark fs-6">#<?= $q['queue_number'] ?></span></td>
                                <td class="fw-bold"><?= htmlspecialchars($q['license_plate']) ?></td>
                                <td><?= htmlspecialchars($q['vehicle_brand_model']) ?></td>
                                <td><?= htmlspecialchars($q['service_type']) ?></td>
                                <td><?= getStatusBadge($q['status']) ?></td>
                                <td><?= !empty($q['mechanic_name']) ? '<i class="fas fa-user-cog text-primary me-1"></i>' . htmlspecialchars($q['mechanic_name']) : '<span class="text-muted">-</span>' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
