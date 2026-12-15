<?php require_once '../app/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-history text-primary me-2"></i> Riwayat Seluruh Transaksi</h2>
        <p class="text-secondary mb-0">Catatan lengkap seluruh transaksi pembayaran servis dan penjualan suku cadang.</p>
    </div>
    <a href="<?= BASE_URL ?>/report" class="btn btn-outline-primary">
        <i class="fas fa-chart-line me-1"></i> Lihat Laporan Keuangan
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No. Invoice</th>
                        <th>Tanggal & Waktu</th>
                        <th>No. SPK</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Metode Bayar</th>
                        <th class="text-end">Total Pembayaran</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Nota</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">Belum ada riwayat transaksi.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td class="fw-bold font-monospace text-primary"><?= htmlspecialchars($t['invoice_number']) ?></td>
                                <td><?= formatDate($t['transaction_date']) ?></td>
                                <td>#<?= htmlspecialchars($t['wo_number']) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($t['customer_name']) ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($t['license_plate']) ?></span><br>
                                    <small class="text-muted"><?= htmlspecialchars($t['brand'] . ' ' . $t['model']) ?></small>
                                </td>
                                <td><span class="badge bg-info text-dark text-uppercase"><?= htmlspecialchars($t['payment_method']) ?></span></td>
                                <td class="text-end fw-bold text-success"><?= formatRupiah($t['total_amount']) ?></td>
                                <td class="text-center"><span class="badge bg-success">LUNAS</span></td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>/workorder/invoice/<?= $t['work_order_id'] ?>" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-receipt me-1"></i> Nota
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
