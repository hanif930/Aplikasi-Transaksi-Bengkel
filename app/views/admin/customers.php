<?php require_once '../app/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-address-book text-primary me-2"></i> Data Pelanggan & Kendaraan</h2>
        <p class="text-secondary mb-0">Database seluruh pelanggan terdaftar beserta riwayat perbaikan mobil dan motor.</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Pelanggan</th>
                        <th>Kontak Telepon</th>
                        <th>Email / Alamat</th>
                        <th>Jumlah Unit Kendaraan</th>
                        <th>Total Servis</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data pelanggan yang tersimpan.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($customers as $c): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($c['name']) ?></td>
                                <td><i class="fab fa-whatsapp text-success me-1"></i> <?= htmlspecialchars($c['phone']) ?></td>
                                <td>
                                    <small><?= htmlspecialchars($c['email'] ?? '-') ?></small><br>
                                    <small class="text-muted"><?= htmlspecialchars($c['address'] ?? '-') ?></small>
                                </td>
                                <td><span class="badge bg-primary"><?= $c['total_vehicles'] ?> Unit</span></td>
                                <td><span class="badge bg-secondary"><?= $c['total_services'] ?> Kali Servis</span></td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>/admin/customerDetail/<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-history me-1"></i> Riwayat Kendaraan & Servis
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
