<?php require_once '../app/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <a href="<?= BASE_URL ?>/workorder" class="btn btn-outline-secondary btn-sm mb-2">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar SPK
        </a>
        <h2 class="fw-bold mb-1 text-dark">
            <i class="fas fa-wrench text-primary me-2"></i> Work Order: <span class="text-primary">#<?= $wo['wo_number'] ?></span>
        </h2>
        <span class="text-muted">Dibuat pada: <?= formatDate($wo['created_at']) ?></span>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/workorder/invoice/<?= $wo['id'] ?>" class="btn btn-success">
            <i class="fas fa-receipt me-1"></i> Cetak Invoice / Kasir
        </a>
    </div>
</div>

<!-- Informasi Kendaraan & Customer -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="fas fa-user me-2"></i> Data Pelanggan
            </div>
            <div class="card-body">
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($wo['customer_name']) ?></h5>
                <p class="text-muted small mb-2"><i class="fas fa-phone me-1"></i> <?= htmlspecialchars($wo['customer_phone']) ?></p>
                <small class="text-secondary d-block"><i class="fas fa-map-marker-alt me-1"></i> <?= htmlspecialchars($wo['customer_address'] ?? 'Alamat tidak diisi') ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="fas fa-car me-2"></i> Data Kendaraan
            </div>
            <div class="card-body">
                <h4 class="fw-bold text-primary mb-1"><?= htmlspecialchars($wo['license_plate']) ?></h4>
                <p class="mb-1 fw-semibold"><?= htmlspecialchars($wo['brand'] . ' ' . $wo['model']) ?></p>
                <div class="text-muted small">
                    <span>Odometer: <strong><?= number_format($wo['odometer'], 0, ',', '.') ?> KM</strong></span>
                    <span class="ms-2">Warna: <?= htmlspecialchars($wo['color'] ?? '-') ?></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="fas fa-tachometer-alt me-2"></i> Status & Mekanik
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <span class="text-muted small d-block">Status Pekerjaan:</span>
                    <div class="mt-1"><?= getStatusBadge($wo['status']) ?></div>
                </div>
                <div>
                    <span class="text-muted small d-block">Mekanik yang Bertugas:</span>
                    <strong class="text-dark">
                        <?= !empty($wo['mechanic_name']) ? '<i class="fas fa-user-cog text-primary me-1"></i>' . htmlspecialchars($wo['mechanic_name']) : '<span class="text-danger">Belum Ditugaskan</span>' ?>
                    </strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Layanan & Spare Part -->
    <div class="col-lg-8">
        <!-- 1. Item Jasa Servis -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-tools text-primary me-2"></i> Jasa & Layanan Perbaikan</h5>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addServiceModal">
                    <i class="fas fa-plus me-1"></i> Tambah Layanan
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Deskripsi Layanan / Jasa</th>
                                <th class="text-end">Biaya</th>
                                <th class="text-center" style="width: 80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($services)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">Belum ada item jasa servis ditambahkan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($services as $s): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= htmlspecialchars($s['service_name']) ?></td>
                                        <td class="text-end fw-bold"><?= formatRupiah($s['price']) ?></td>
                                        <td class="text-center">
                                            <a href="<?= BASE_URL ?>/workorder/removeService/<?= $s['id'] ?>/<?= $wo['id'] ?>" class="text-danger" onclick="return confirm('Hapus item jasa ini?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th class="text-end">Subtotal Jasa Servis:</th>
                                <th class="text-end text-primary"><?= formatRupiah($wo['total_services']) ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- 2. Item Sparepart Digunakan -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-cogs text-primary me-2"></i> Penggunaan Spare Part & Material</h5>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addPartModal">
                    <i class="fas fa-plus me-1"></i> Ambil Spare Part
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode & Nama Part</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-center" style="width: 80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($spareparts)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-3 text-muted">Belum ada spare part yang digunakan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($spareparts as $p): ?>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold"><?= htmlspecialchars($p['sparepart_name']) ?></span><br>
                                            <small class="text-muted">Kode: <?= htmlspecialchars($p['sparepart_code']) ?></small>
                                        </td>
                                        <td class="text-center"><?= $p['qty'] ?> <?= $p['unit'] ?></td>
                                        <td class="text-end"><?= formatRupiah($p['price']) ?></td>
                                        <td class="text-end fw-bold"><?= formatRupiah($p['subtotal']) ?></td>
                                        <td class="text-center">
                                            <a href="<?= BASE_URL ?>/workorder/removeSparepart/<?= $p['id'] ?>/<?= $wo['id'] ?>" class="text-danger" onclick="return confirm('Kembalikan part ini ke stok?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Subtotal Spare Part:</th>
                                <th class="text-end text-primary"><?= formatRupiah($wo['total_spareparts']) ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Ringkasan & Form Update Progress -->
    <div class="col-lg-4">
        <!-- Grand Total Card -->
        <div class="card shadow-sm border-0 mb-4 bg-light">
            <div class="card-body p-4 text-center">
                <span class="text-muted small text-uppercase fw-semibold">Grand Total Estimasi</span>
                <h2 class="display-6 fw-bold text-success my-2"><?= formatRupiah($wo['grand_total']) ?></h2>
                <small class="text-muted d-block">Jasa: <?= formatRupiah($wo['total_services']) ?> | Part: <?= formatRupiah($wo['total_spareparts']) ?></small>
            </div>
        </div>

        <!-- Update Progres Form -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="fas fa-edit me-2"></i> Perbarui Status & Mekanik
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/workorder/updateProgress" method="POST">
                    <input type="hidden" name="work_order_id" value="<?= $wo['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pengerjaan</label>
                        <select name="status" class="form-select">
                            <option value="queued" <?= $wo['status'] === 'queued' ? 'selected' : '' ?>>Menunggu Antrean (Queued)</option>
                            <option value="in_progress" <?= $wo['status'] === 'in_progress' ? 'selected' : '' ?>>Sedang Dikerjakan (In Progress)</option>
                            <option value="testing" <?= $wo['status'] === 'testing' ? 'selected' : '' ?>>Uji Coba & Pengecekan Akhir (Testing)</option>
                            <option value="completed" <?= $wo['status'] === 'completed' ? 'selected' : '' ?>>Pengerjaan Selesai (Completed)</option>
                            <option value="invoiced" <?= $wo['status'] === 'invoiced' ? 'selected' : '' ?>>Sudah Dibayar & Lunas (Invoiced)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tugaskan Mekanik</label>
                        <select name="mechanic_id" class="form-select">
                            <option value="">-- Pilih Mekanik --</option>
                            <?php foreach ($mechanics as $m): ?>
                                <option value="<?= $m['id'] ?>" <?= $wo['mechanic_id'] == $m['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Progres Pengerjaan</label>
                        <textarea name="progress_notes" class="form-control" rows="3" placeholder="Deskripsikan proses perbaikan yang dilakukan..."><?= htmlspecialchars($wo['progress_notes'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-1"></i> Simpan Pembaharuan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Layanan Jasa -->
<div class="modal fade" id="addServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= BASE_URL ?>/workorder/addService" method="POST">
                <input type="hidden" name="work_order_id" value="<?= $wo['id'] ?>">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus me-1"></i> Tambah Item Jasa / Layanan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Dari Katalog Layanan</label>
                        <select name="service_id" class="form-select">
                            <option value="">-- Pilih Layanan Tersedia --</option>
                            <?php foreach ($serviceList as $sl): ?>
                                <option value="<?= $sl['id'] ?>"><?= htmlspecialchars($sl['name']) ?> (<?= formatRupiah($sl['price']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="text-center my-2 text-muted small">--- ATAU INPUT MANUAL ---</div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Layanan Custom</label>
                        <input type="text" name="service_name" class="form-control" placeholder="Contoh: Las Knalpot Bocor">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tarif Jasa (Rp)</label>
                        <input type="number" name="price" class="form-control" placeholder="Contoh: 150000">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambahkan ke SPK</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Sparepart -->
<div class="modal fade" id="addPartModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= BASE_URL ?>/workorder/addSparepart" method="POST">
                <input type="hidden" name="work_order_id" value="<?= $wo['id'] ?>">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-cogs me-1"></i> Ambil Spare Part & Potong Stok</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Spare Part</label>
                        <select name="sparepart_id" class="form-select" required>
                            <option value="">-- Pilih Spare Part --</option>
                            <?php foreach ($sparepartList as $sp): ?>
                                <option value="<?= $sp['id'] ?>" <?= $sp['stock'] <= 0 ? 'disabled' : '' ?>>
                                    <?= htmlspecialchars($sp['name']) ?> | Stok: <?= $sp['stock'] ?> <?= $sp['unit'] ?> | @<?= formatRupiah($sp['sell_price']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah (Qty)</label>
                        <input type="number" name="qty" class="form-control" value="1" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Gunakan & Potong Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
