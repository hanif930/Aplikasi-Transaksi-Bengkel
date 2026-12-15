<?php require_once '../app/views/layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>/mechanic" class="btn btn-outline-secondary btn-sm mb-2">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Tugas
    </a>
    <h2 class="fw-bold mb-1"><i class="fas fa-wrench text-primary me-2"></i> Pengerjaan Unit: <?= htmlspecialchars($wo['license_plate']) ?></h2>
    <p class="text-secondary mb-0">No. Work Order: <strong>#<?= $wo['wo_number'] ?></strong> (<?= htmlspecialchars($wo['brand'] . ' ' . $wo['model']) ?>)</p>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <!-- Form Update Progres Pengerjaan -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="fas fa-tasks me-2"></i> Update Progres Pekerjaan
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/workorder/updateProgress" method="POST">
                    <input type="hidden" name="work_order_id" value="<?= $wo['id'] ?>">
                    <input type="hidden" name="mechanic_id" value="<?= $wo['mechanic_id'] ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Tahapan Servis <span class="text-danger">*</span></label>
                        <select name="status" class="form-select fs-6 py-2" required>
                            <option value="in_progress" <?= $wo['status'] === 'in_progress' ? 'selected' : '' ?>>Sedang Dikerjakan (In Progress)</option>
                            <option value="testing" <?= $wo['status'] === 'testing' ? 'selected' : '' ?>>Uji Coba & Pemeriksaan Akhir (Testing)</option>
                            <option value="completed" <?= $wo['status'] === 'completed' ? 'selected' : '' ?>>Pengerjaan Selesai Siap Diambil (Completed)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Mekanik / Tindakan yang Dilakukan</label>
                        <textarea name="progress_notes" class="form-control" rows="4" placeholder="Contoh: Sudah kuras oli, ganti busi 4 buah, scanner OBD normal..."><?= htmlspecialchars($wo['progress_notes'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="fas fa-check me-1"></i> Simpan Progres Pekerjaan
                    </button>
                </form>
            </div>
        </div>

        <!-- Rincian Layanan Jasa -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light fw-bold text-dark">
                <i class="fas fa-list-check text-primary me-2"></i> Layanan yang Harus Dilakukan
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php if (empty($services)): ?>
                        <li class="list-group-item text-muted">Belum ada item layanan.</li>
                    <?php else: ?>
                        <?php foreach ($services as $svc): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-check text-success me-2"></i> <?= htmlspecialchars($svc['service_name']) ?></div>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- Ambil & Pakai Spare Part -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="fas fa-cogs me-2"></i> Penggunaan Spare Part</span>
                <button class="btn btn-sm btn-light text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#mechanicPartModal">
                    <i class="fas fa-plus me-1"></i> Ambil Part
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Part</th>
                                <th class="text-center">Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($spareparts)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada spare part yang diambil untuk unit ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($spareparts as $p): ?>
                                    <tr>
                                        <td>
                                            <span class="fw-semibold"><?= htmlspecialchars($p['sparepart_name']) ?></span><br>
                                            <small class="text-muted"><?= htmlspecialchars($p['sparepart_code']) ?></small>
                                        </td>
                                        <td class="text-center fw-bold"><?= $p['qty'] ?> <?= $p['unit'] ?></td>
                                        <td><?= formatRupiah($p['subtotal']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ambil Part oleh Mekanik -->
<div class="modal fade" id="mechanicPartModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= BASE_URL ?>/workorder/addSparepart" method="POST">
                <input type="hidden" name="work_order_id" value="<?= $wo['id'] ?>">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-cogs me-2"></i> Ambil Spare Part dari Gudang</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Spare Part</label>
                        <select name="sparepart_id" class="form-select" required>
                            <option value="">-- Pilih Part Gudang --</option>
                            <?php foreach ($sparepartList as $sp): ?>
                                <option value="<?= $sp['id'] ?>" <?= $sp['stock'] <= 0 ? 'disabled' : '' ?>>
                                    <?= htmlspecialchars($sp['name']) ?> (Sisa: <?= $sp['stock'] ?> <?= $sp['unit'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah yang Dipakai</label>
                        <input type="number" name="qty" class="form-control" value="1" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Gunakan Part</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
