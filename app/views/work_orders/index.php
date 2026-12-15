<?php require_once '../app/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-clipboard-list text-primary me-2"></i> Work Order Bengkel (SPK)</h2>
        <p class="text-secondary mb-0">Kelola Surat Perintah Kerja, penetapan mekanik, dan progress pengerjaan unit.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/workorder/create" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Buat SPK Baru
        </a>
    </div>
</div>

<!-- Filter Tabs -->
<ul class="nav nav-pills mb-3">
    <li class="nav-item">
        <a class="nav-link <?= empty($selectedStatus) ? 'active' : '' ?>" href="<?= BASE_URL ?>/workorder">Semua SPK</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $selectedStatus === 'queued' ? 'active' : '' ?>" href="<?= BASE_URL ?>/workorder?status=queued">Antre</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $selectedStatus === 'in_progress' ? 'active' : '' ?>" href="<?= BASE_URL ?>/workorder?status=in_progress">Dikerjakan</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $selectedStatus === 'testing' ? 'active' : '' ?>" href="<?= BASE_URL ?>/workorder?status=testing">Pengecekan Akhir</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $selectedStatus === 'completed' ? 'active' : '' ?>" href="<?= BASE_URL ?>/workorder?status=completed">Selesai</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $selectedStatus === 'invoiced' ? 'active' : '' ?>" href="<?= BASE_URL ?>/workorder?status=invoiced">Lunas / Faktur</a>
    </li>
</ul>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No. SPK</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Mekanik</th>
                        <th>Biaya Jasa</th>
                        <th>Biaya Part</th>
                        <th>Grand Total</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($workOrders)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">Belum ada data Work Order.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($workOrders as $wo): ?>
                            <tr>
                                <td class="fw-bold text-primary">#<?= $wo['wo_number'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($wo['customer_name']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($wo['customer_phone']) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($wo['license_plate']) ?></span><br>
                                    <small><?= htmlspecialchars($wo['brand'] . ' ' . $wo['model']) ?></small>
                                </td>
                                <td>
                                    <?= !empty($wo['mechanic_name']) ? '<i class="fas fa-user-cog text-primary me-1"></i>' . htmlspecialchars($wo['mechanic_name']) : '<span class="text-danger small">Belum ada</span>' ?>
                                </td>
                                <td><?= formatRupiah($wo['total_services']) ?></td>
                                <td><?= formatRupiah($wo['total_spareparts']) ?></td>
                                <td class="fw-bold text-success"><?= formatRupiah($wo['grand_total']) ?></td>
                                <td><?= getStatusBadge($wo['status']) ?></td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= BASE_URL ?>/workorder/detail/<?= $wo['id'] ?>" class="btn btn-primary" title="Kelola Item & Progres">
                                            <i class="fas fa-wrench me-1"></i> Kelola
                                        </a>
                                        <a href="<?= BASE_URL ?>/workorder/invoice/<?= $wo['id'] ?>" class="btn btn-outline-secondary" title="Invoice / Pembayaran">
                                            <i class="fas fa-receipt"></i>
                                        </a>
                                    </div>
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
