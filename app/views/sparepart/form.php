<?php require_once '../app/views/layouts/header.php'; ?>

<?php
$isEdit = isset($part);
$actionUrl = $isEdit ? BASE_URL . '/sparepart/update/' . $part['id'] : BASE_URL . '/sparepart/store';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-boxes me-2"></i> <?= $isEdit ? 'Edit Spare Part' : 'Tambah Spare Part Baru' ?>
                </h4>
            </div>
            <div class="card-body p-4">
                <form action="<?= $actionUrl ?>" method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Kode Spare Part <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control text-uppercase" placeholder="Contoh: FLT-AVZ-01" required value="<?= $isEdit ? htmlspecialchars($part['code']) : '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori Part</label>
                            <input type="text" name="category" class="form-control" placeholder="Contoh: Pelumas / Filter / Rem" required value="<?= $isEdit ? htmlspecialchars($part['category']) : 'Umum' ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Spare Part & Spesifikasi <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Oli Shell Helix HX7 10W-40 (4 Liter)" required value="<?= $isEdit ? htmlspecialchars($part['name']) : '' ?>">
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Harga Beli / Kulakan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="buy_price" class="form-control" required placeholder="0" value="<?= $isEdit ? (int)$part['buy_price'] : '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga Jual ke Pelanggan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="sell_price" class="form-control" required placeholder="0" value="<?= $isEdit ? (int)$part['sell_price'] : '' ?>">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Stok Saat Ini <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control" required value="<?= $isEdit ? $part['stock'] : '0' ?>" min="0">
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Batas Minimum Stok</label>
                            <input type="number" name="min_stock" class="form-control" required value="<?= $isEdit ? $part['min_stock'] : '5' ?>" min="1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Satuan Unit</label>
                            <input type="text" name="unit" class="form-control" placeholder="Pcs / Botol / Set" value="<?= $isEdit ? htmlspecialchars($part['unit']) : 'Pcs' ?>" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/sparepart" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i> Simpan Data Part
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
