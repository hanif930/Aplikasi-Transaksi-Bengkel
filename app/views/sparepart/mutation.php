<?php require_once '../app/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <a href="<?= BASE_URL ?>/sparepart" class="btn btn-outline-secondary btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Spare Part
        </a>
        <h2 class="fw-bold mb-1"><i class="fas fa-exchange-alt text-primary me-2"></i> Pencatatan Barang Masuk & Keluar</h2>
        <p class="text-secondary mb-0">Catat suplai stok baru dari supplier atau pengeluaran internal dan pantau histori mutasi.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMutationModal">
        <i class="fas fa-plus me-1"></i> Catat Mutasi Baru
    </button>
</div>

<!-- Riwayat Mutasi Barang -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white fw-bold">
        <i class="fas fa-history me-2"></i> Log Riwayat Keluar & Masuk Barang
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Waktu & Tanggal</th>
                        <th>Jenis Mutasi</th>
                        <th>Kode Part</th>
                        <th>Nama Spare Part</th>
                        <th class="text-center">Jumlah (Qty)</th>
                        <th>No. Referensi</th>
                        <th>Catatan / Keterangan</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mutations)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada riwayat mutasi barang tercatat.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mutations as $m): ?>
                            <tr>
                                <td><?= formatDate($m['created_at']) ?></td>
                                <td>
                                    <?php if ($m['type'] === 'in'): ?>
                                        <span class="badge bg-success"><i class="fas fa-arrow-down me-1"></i> Masuk (Restock)</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><i class="fas fa-arrow-up me-1"></i> Keluar</span>
                                    <?php endif; ?>
                                </td>
                                <td class="font-monospace fw-bold"><?= htmlspecialchars($m['sparepart_code']) ?></td>
                                <td><?= htmlspecialchars($m['sparepart_name']) ?></td>
                                <td class="text-center fw-bold fs-6">
                                    <?= $m['type'] === 'in' ? '+' : '-' ?><?= $m['qty'] ?> <?= $m['unit'] ?>
                                </td>
                                <td><code><?= htmlspecialchars($m['reference_no'] ?? '-') ?></code></td>
                                <td><?= htmlspecialchars($m['notes'] ?? '-') ?></td>
                                <td><small class="text-muted"><?= htmlspecialchars($m['user_name'] ?? 'Sistem') ?></small></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Catat Mutasi Baru -->
<div class="modal fade" id="addMutationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= BASE_URL ?>/sparepart/recordMutation" method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-exchange-alt me-2"></i> Input Barang Masuk / Keluar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Spare Part <span class="text-danger">*</span></label>
                        <select name="sparepart_id" class="form-select" required>
                            <option value="">-- Pilih Spare Part --</option>
                            <?php foreach ($spareparts as $sp): ?>
                                <option value="<?= $sp['id'] ?>">
                                    <?= htmlspecialchars($sp['name']) ?> (Stok Saat Ini: <?= $sp['stock'] ?> <?= $sp['unit'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipe Mutasi <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="in">Barang Masuk (Pembelian Supplier / Restock)</option>
                            <option value="out">Barang Keluar (Penjualan Langsung / Pemakaian)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah (Qty) <span class="text-danger">*</span></label>
                        <input type="number" name="qty" class="form-control" value="1" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. Referensi / No. Surat Jalan Supplier</label>
                        <input type="text" name="reference_no" class="form-control" placeholder="Contoh: PO-SUP-202611-01">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan Tambahan</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Contoh: Pembelian stok bulanan dari Distributor Motul"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Mutasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
