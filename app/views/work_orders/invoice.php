<?php require_once '../app/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 no-print flex-wrap gap-2">
    <div>
        <a href="<?= BASE_URL ?>/workorder/detail/<?= $wo['id'] ?>" class="btn btn-outline-secondary btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Work Order
        </a>
        <h2 class="fw-bold mb-0"><i class="fas fa-file-invoice-dollar text-primary me-2"></i> Nota / Faktur Servis Kendaraan</h2>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print me-1"></i> Cetak Invoice / Nota
        </button>
        <?php if (!$transaction): ?>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                <i class="fas fa-cash-register me-1"></i> Proses Pembayaran
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- Lembar Invoice / Nota Kasir Bengkel -->
<div class="card shadow-sm border-0 p-4 p-md-5 bg-white print-area">
    <!-- Header Invoice -->
    <div class="row align-items-center border-bottom pb-4 mb-4">
        <div class="col-sm-7">
            <h3 class="fw-bold text-dark text-uppercase mb-1">
                <i class="fas fa-wrench text-warning me-2"></i> <?= APP_NAME ?>
            </h3>
            <p class="text-secondary small mb-0">
                Pusat Perawatan & Perbaikan Mobil & Motor Berkualitas<br>
                Jl. Otomotif Raya No. 88 | Telp / WA: 0812-3456-7890<br>
                Email: info@autobengkelpro.com
            </p>
        </div>
        <div class="col-sm-5 text-sm-end mt-3 mt-sm-0">
            <span class="badge bg-<?= $transaction ? 'success' : 'warning text-dark' ?> fs-6 py-2 px-3 mb-2">
                <?= $transaction ? 'LUNAS (PAID)' : 'MENUNGGU PEMBAYARAN' ?>
            </span>
            <h5 class="fw-bold mb-0 text-dark">
                <?= $transaction ? htmlspecialchars($transaction['invoice_number']) : 'DRAFT NOTA #' . $wo['wo_number'] ?>
            </h5>
            <small class="text-muted">Tanggal: <?= formatDate($transaction['transaction_date'] ?? $wo['created_at']) ?></small>
        </div>
    </div>

    <!-- Informasi Pemilik & Kendaraan -->
    <div class="row mb-4">
        <div class="col-6">
            <h6 class="text-muted text-uppercase fw-bold small">Diterbitkan Untuk:</h6>
            <h5 class="fw-bold mb-1"><?= htmlspecialchars($wo['customer_name']) ?></h5>
            <div class="small text-secondary">
                Telepon: <?= htmlspecialchars($wo['customer_phone']) ?><br>
                Alamat: <?= htmlspecialchars($wo['customer_address'] ?? '-') ?>
            </div>
        </div>
        <div class="col-6 text-end">
            <h6 class="text-muted text-uppercase fw-bold small">Identitas Kendaraan:</h6>
            <h5 class="fw-bold text-primary mb-1"><?= htmlspecialchars($wo['license_plate']) ?></h5>
            <div class="small text-secondary">
                Tipe: <?= htmlspecialchars($wo['brand'] . ' ' . $wo['model']) ?><br>
                Kilometer: <?= number_format($wo['odometer'], 0, ',', '.') ?> KM<br>
                Mekanik: <?= htmlspecialchars($wo['mechanic_name'] ?? 'Tim Mekanik') ?>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Layanan & Part -->
    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th>Rincian Jasa & Spare Part</th>
                    <th class="text-center" style="width: 90px;">Qty</th>
                    <th class="text-end" style="width: 140px;">Harga</th>
                    <th class="text-end" style="width: 150px;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; ?>
                <!-- Jasa -->
                <?php foreach ($services as $svc): ?>
                    <tr>
                        <td class="text-center"><?= $i++ ?></td>
                        <td>
                            <i class="fas fa-tools text-muted me-1"></i> [JASA] <?= htmlspecialchars($svc['service_name']) ?>
                        </td>
                        <td class="text-center">1</td>
                        <td class="text-end"><?= formatRupiah($svc['price']) ?></td>
                        <td class="text-end"><?= formatRupiah($svc['price']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <!-- Sparepart -->
                <?php foreach ($spareparts as $prt): ?>
                    <tr>
                        <td class="text-center"><?= $i++ ?></td>
                        <td>
                            <i class="fas fa-cogs text-muted me-1"></i> [PART] <?= htmlspecialchars($prt['sparepart_name']) ?> (<?= htmlspecialchars($prt['sparepart_code']) ?>)
                        </td>
                        <td class="text-center"><?= $prt['qty'] ?> <?= $prt['unit'] ?></td>
                        <td class="text-end"><?= formatRupiah($prt['price']) ?></td>
                        <td class="text-end"><?= formatRupiah($prt['subtotal']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end fw-bold">Total Biaya Jasa Servis:</td>
                    <td class="text-end"><?= formatRupiah($wo['total_services']) ?></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end fw-bold">Total Biaya Spare Part:</td>
                    <td class="text-end"><?= formatRupiah($wo['total_spareparts']) ?></td>
                </tr>
                <tr class="table-light fs-5">
                    <td colspan="4" class="text-end fw-bold text-dark">GRAND TOTAL:</td>
                    <td class="text-end fw-bold text-success"><?= formatRupiah($wo['grand_total']) ?></td>
                </tr>
                <?php if ($transaction): ?>
                    <tr>
                        <td colspan="4" class="text-end text-muted">Jumlah Dibayarkan (<?= strtoupper($transaction['payment_method']) ?>):</td>
                        <td class="text-end"><?= formatRupiah($transaction['paid_amount']) ?></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-end text-muted">Kembalian:</td>
                        <td class="text-end"><?= formatRupiah($transaction['change_amount']) ?></td>
                    </tr>
                <?php endif; ?>
            </tfoot>
        </table>
    </div>

    <!-- Garansi & Tanda Tangan -->
    <div class="row pt-4 mt-2">
        <div class="col-7 small text-muted">
            <h6 class="fw-bold text-dark">Ketentuan Garansi Servis:</h6>
            <ul class="ps-3 mb-0">
                <li>Garansi jasa servis berlaku 14 hari sejak tanggal pengerjaan selesai.</li>
                <li>Garansi suku cadang sesuai dengan ketentuan masing-masing distributor resmi.</li>
                <li>Nota atau faktur ini merupakan bukti sah pembayaran servis.</li>
            </ul>
        </div>
        <div class="col-5 text-center">
            <p class="small text-muted mb-5">Hormat Kami,<br><strong>Kasir / Admin Bengkel</strong></p>
            <p class="border-top pt-2 d-inline-block px-4 fw-bold">( <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?> )</p>
        </div>
    </div>
</div>

<!-- Modal Bayar -->
<?php if (!$transaction): ?>
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= BASE_URL ?>/workorder/pay" method="POST">
                    <input type="hidden" name="work_order_id" value="<?= $wo['id'] ?>">
                    <input type="hidden" name="total_amount" value="<?= $wo['grand_total'] ?>">

                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title"><i class="fas fa-cash-register me-2"></i> Kasir Pembayaran Servis</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3 text-center bg-light p-3 rounded">
                            <span class="text-muted small">Total Tagihan Servis:</span>
                            <h2 class="fw-bold text-success my-1"><?= formatRupiah($wo['grand_total']) ?></h2>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select">
                                <option value="cash">Tunai (Cash)</option>
                                <option value="transfer">Transfer Bank (BCA / Mandiri / BRI)</option>
                                <option value="qris">QRIS / E-Wallet</option>
                                <option value="debit">Kartu Debit</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jumlah Uang Diterima (Rp)</label>
                            <input type="number" name="paid_amount" class="form-control" value="<?= $wo['grand_total'] ?>" min="<?= $wo['grand_total'] ?>" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Proses & Terbitkan Invoice</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once '../app/views/layouts/footer.php'; ?>
