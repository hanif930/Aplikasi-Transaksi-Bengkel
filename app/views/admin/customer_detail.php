<?php require_once '../app/views/layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>/admin/customers" class="btn btn-outline-secondary btn-sm mb-2">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Pelanggan
    </a>
    <h2 class="fw-bold text-dark mb-1"><i class="fas fa-user-circle text-primary me-2"></i> Profil & Riwayat Servis: <?= htmlspecialchars($customer['name']) ?></h2>
    <p class="text-secondary mb-0">Informasi kontak, unit mobil/motor terdaftar, dan log seluruh perbaikan yang pernah dilakukan.</p>
</div>

<div class="row g-4 mb-4">
    <!-- Info Pelanggan -->
    <div class="col-md-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="fas fa-id-card me-2"></i> Informasi Kontak
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted" style="width: 40%;">Nama:</td>
                        <td class="fw-bold"><?= htmlspecialchars($customer['name']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Telepon:</td>
                        <td><?= htmlspecialchars($customer['phone']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email:</td>
                        <td><?= htmlspecialchars($customer['email'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Alamat:</td>
                        <td><?= htmlspecialchars($customer['address'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Terdaftar Sejak:</td>
                        <td><?= formatDate($customer['created_at']) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Kendaraan Terdaftar -->
    <div class="col-md-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="fas fa-car text-primary me-2"></i> Kendaraan Milik Pelanggan</span>
                <span class="badge bg-primary"><?= count($vehicles) ?> Unit</span>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php if (empty($vehicles)): ?>
                        <li class="list-group-item text-muted text-center py-3">Belum ada unit kendaraan tersimpan.</li>
                    <?php else: ?>
                        <?php foreach ($vehicles as $v): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <h6 class="mb-0 fw-bold text-primary"><?= htmlspecialchars($v['license_plate']) ?></h6>
                                    <span class="text-dark"><?= htmlspecialchars($v['brand'] . ' ' . $v['model']) ?></span>
                                    <small class="text-muted">(Tahun: <?= $v['year'] ?? '-' ?>, Warna: <?= htmlspecialchars($v['color'] ?? '-') ?>)</small>
                                </div>
                                <span class="badge bg-light text-dark border">Mobil/Motor</span>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Servis / Perbaikan -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white fw-bold">
        <i class="fas fa-history me-2"></i> Riwayat Servis & Perbaikan Kendaraan
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. SPK</th>
                        <th>Tanggal Servis</th>
                        <th>No. Polisi / Kendaraan</th>
                        <th>Mekanik</th>
                        <th>Kilometer (KM)</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th class="text-end">Nota</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($history)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada riwayat servis untuk pelanggan ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($history as $h): ?>
                            <tr>
                                <td class="fw-bold text-primary">#<?= $h['wo_number'] ?></td>
                                <td><?= formatDate($h['created_at']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($h['license_plate']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($h['brand'] . ' ' . $h['model']) ?></small>
                                </td>
                                <td><?= !empty($h['mechanic_name']) ? htmlspecialchars($h['mechanic_name']) : '-' ?></td>
                                <td><?= number_format($h['odometer'], 0, ',', '.') ?> KM</td>
                                <td class="fw-bold text-success"><?= formatRupiah($h['grand_total']) ?></td>
                                <td><?= getStatusBadge($h['status']) ?></td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>/workorder/invoice/<?= $h['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-receipt me-1"></i> Cetak Invoice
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

<?php require_once '../app/views/layouts/footer.php'; ?>
