<?php require_once '../app/views/layouts/header.php'; ?>

<div id="realtime-queue-container">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-1"><i class="fas fa-tv text-primary me-2"></i> Papan Antrean Servis Real-Time</h2>
            <p class="text-secondary mb-0">Halaman ini otomatis memperbarui data status antrean pengerjaan mobil setiap 10 detik.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success px-3 py-2"><i class="fas fa-circle text-light me-1 fa-fade"></i> Live Updates Aktif</span>
            <a href="<?= BASE_URL ?>/booking" class="btn btn-primary btn-sm">
                <i class="fas fa-calendar-plus me-1"></i> Booking Servis
            </a>
        </div>
    </div>

    <!-- Live Grid Cards -->
    <div class="row" id="queue-items-list">
        <?php if (empty($queue)): ?>
            <div class="col-12 text-center py-5 text-muted">
                <i class="fas fa-calendar-check fa-3x mb-3 text-secondary"></i>
                <p class="fs-5">Belum ada antrean servis pada hari ini.</p>
            </div>
        <?php else: ?>
            <?php foreach ($queue as $item): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 queue-box <?= $item['status'] ?> shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <?= getStatusBadge($item['status']) ?>
                                <span class="fs-3 fw-bold text-primary">#<?= $item['queue_number'] ?? '-' ?></span>
                            </div>
                            <h4 class="card-title fw-bold text-dark mb-1"><?= htmlspecialchars($item['license_plate']) ?></h4>
                            <p class="text-muted small mb-3"><i class="fas fa-car me-1"></i> <?= htmlspecialchars($item['vehicle_brand_model']) ?></p>
                            
                            <div class="border-top pt-2 small">
                                <div class="mb-1"><strong>Layanan:</strong> <?= htmlspecialchars($item['service_type']) ?></div>
                                <div class="mb-1"><strong>Customer:</strong> <?= htmlspecialchars(substr($item['customer_name'], 0, 3) . '***') ?></div>
                                <?php if (!empty($item['mechanic_name'])): ?>
                                    <div class="text-primary mt-2">
                                        <i class="fas fa-user-cog me-1"></i> <strong>Mekanik:</strong> <?= htmlspecialchars($item['mechanic_name']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
