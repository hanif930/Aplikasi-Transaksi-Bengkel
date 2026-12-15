<?php require_once '../app/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-tachometer-alt text-primary me-2"></i> Dashboard Admin Bengkel</h2>
        <p class="text-secondary mb-0">Ringkasan performa operasional dan finansial bengkel hari ini</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/workorder/create" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> SPK Baru (Check-in Langsung)
        </a>
        <a href="<?= BASE_URL ?>/admin/queue" class="btn btn-outline-dark">
            <i class="fas fa-users-cog me-1"></i> Kelola Antrean Booking
        </a>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 border-start border-4 border-primary">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Antrean Hari Ini</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0"><?= count($todayQueue) ?></h3>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-car"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 border-start border-4 border-warning">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Servis Dikerjakan</span>
                    <h3 class="fw-bold text-warning mt-1 mb-0"><?= count($activeWO) ?></h3>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-tools"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 border-start border-4 border-danger">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Stok Part Menipis</span>
                    <h3 class="fw-bold text-danger mt-1 mb-0"><?= count($lowStock) ?></h3>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 border-start border-4 border-success">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Omset Bulan Ini</span>
                    <h3 class="fw-bold text-success mt-1 mb-0"><?= formatRupiah($summary['total_revenue'] ?? 0) ?></h3>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Pengerjaan Berlangsung -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-wrench text-primary me-2"></i> Unit Dalam Pengerjaan</h5>
                <a href="<?= BASE_URL ?>/workorder" class="btn btn-sm btn-outline-primary">Lihat Semua SPK</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. SPK</th>
                                <th>Pelanggan</th>
                                <th>Kendaraan</th>
                                <th>Mekanik</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($activeWO)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Tidak ada unit yang sedang dikerjakan saat ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($activeWO as $wo): ?>
                                    <tr>
                                        <td class="fw-bold text-primary">#<?= $wo['wo_number'] ?></td>
                                        <td><?= htmlspecialchars($wo['customer_name']) ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($wo['license_plate']) ?></strong><br>
                                            <small class="text-muted"><?= htmlspecialchars($wo['brand'] . ' ' . $wo['model']) ?></small>
                                        </td>
                                        <td><?= !empty($wo['mechanic_name']) ? '<i class="fas fa-user-cog text-primary me-1"></i>' . htmlspecialchars($wo['mechanic_name']) : '<span class="text-danger">Belum ditentukan</span>' ?></td>
                                        <td><?= getStatusBadge($wo['status']) ?></td>
                                        <td class="text-end">
                                            <a href="<?= BASE_URL ?>/workorder/detail/<?= $wo['id'] ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit me-1"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Peringatan Stok Menipis -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-danger text-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="fas fa-boxes me-2"></i> Peringatan Stok Kritis</h5>
                <a href="<?= BASE_URL ?>/sparepart/mutation" class="btn btn-sm btn-light text-danger fw-semibold">+ Restock</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php if (empty($lowStock)): ?>
                        <li class="list-group-item text-center py-4 text-muted">Seluruh stok spare part masih dalam batas aman.</li>
                    <?php else: ?>
                        <?php foreach (array_slice($lowStock, 0, 5) as $part): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <h6 class="mb-0 fw-bold"><?= htmlspecialchars($part['name']) ?></h6>
                                    <small class="text-muted">Kode: <?= htmlspecialchars($part['code']) ?> | Min: <?= $part['min_stock'] ?> <?= $part['unit'] ?></small>
                                </div>
                                <span class="badge bg-danger rounded-pill fs-6"><?= $part['stock'] ?> <?= $part['unit'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="card-footer bg-white text-center py-2 border-top">
                <a href="<?= BASE_URL ?>/sparepart" class="small text-decoration-none fw-semibold">Kelola Seluruh Spare Part &rarr;</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
