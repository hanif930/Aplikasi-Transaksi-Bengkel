<?php require_once '../app/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 no-print">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-chart-line text-primary me-2"></i> Laporan Keuangan & Laba Rugi Bengkel</h2>
        <p class="text-secondary mb-0">Analisis pendapatan jasa, penjualan spare part, beban pokok penjualan (HPP), dan laba kotor.</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="fas fa-print me-1"></i> Cetak Laporan
        </button>
    </div>
</div>

<!-- Form Filter Periode Tanggal -->
<div class="card shadow-sm border-0 mb-4 no-print">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/report" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Dari Tanggal:</label>
                <input type="date" name="start_date" class="form-control" value="<?= $startDate ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Sampai Tanggal:</label>
                <input type="date" name="end_date" class="form-control" value="<?= $endDate ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-1"></i> Terapkan Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Finansial Card -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-primary">
            <div class="card-body">
                <span class="text-muted small text-uppercase fw-semibold">Total Omset (Pendapatan)</span>
                <h3 class="fw-bold text-primary mt-2 mb-0"><?= formatRupiah($summary['total_revenue'] ?? 0) ?></h3>
                <small class="text-muted"><?= $summary['total_transactions'] ?? 0 ?> Transaksi Lunas</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-info">
            <div class="card-body">
                <span class="text-muted small text-uppercase fw-semibold">Pendapatan Jasa Servis</span>
                <h3 class="fw-bold text-info mt-2 mb-0"><?= formatRupiah($summary['total_service_income'] ?? 0) ?></h3>
                <small class="text-muted">Jasa Mekanik & Tuneup</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-warning">
            <div class="card-body">
                <span class="text-muted small text-uppercase fw-semibold">Penjualan Spare Part</span>
                <h3 class="fw-bold text-warning mt-2 mb-0"><?= formatRupiah($summary['total_sparepart_sales'] ?? 0) ?></h3>
                <small class="text-muted">Modal/HPP: <?= formatRupiah($cogs) ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-success">
            <div class="card-body">
                <span class="text-muted small text-uppercase fw-semibold">Estimasi Laba Kotor</span>
                <h3 class="fw-bold text-success mt-2 mb-0"><?= formatRupiah($grossProfit) ?></h3>
                <small class="text-success fw-semibold"><i class="fas fa-arrow-up me-1"></i> Omset - HPP Part</small>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Riwayat Transaksi Finansial -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
        <span><i class="fas fa-receipt me-2"></i> Rincian Transaksi (<?= formatDateOnly($startDate) ?> s/d <?= formatDateOnly($endDate) ?>)</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Invoice</th>
                        <th>Waktu Transaksi</th>
                        <th>Pelanggan</th>
                        <th>No. Polisi Kendaraan</th>
                        <th>Metode Bayar</th>
                        <th class="text-end">Total Tagihan</th>
                        <th class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Tidak ada transaksi pada periode ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($t['invoice_number']) ?></td>
                                <td><?= formatDate($t['transaction_date']) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($t['customer_name']) ?></td>
                                <td><?= htmlspecialchars($t['license_plate']) ?> (<?= htmlspecialchars($t['brand'] . ' ' . $t['model']) ?>)</td>
                                <td><span class="badge bg-secondary text-uppercase"><?= htmlspecialchars($t['payment_method']) ?></span></td>
                                <td class="text-end fw-bold text-success"><?= formatRupiah($t['total_amount']) ?></td>
                                <td class="text-center no-print">
                                    <a href="<?= BASE_URL ?>/workorder/invoice/<?= $t['work_order_id'] ?>" class="btn btn-sm btn-outline-primary" title="Lihat Nota">
                                        <i class="fas fa-eye"></i>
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
