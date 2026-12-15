<?php require_once '../app/views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0 fw-bold"><i class="fas fa-clipboard-check me-2"></i> Buat Surat Perintah Kerja (Check-in Langsung)</h4>
                <small>Gunakan form ini untuk unit kendaraan yang datang langsung (walk-in) tanpa reservasi booking online.</small>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASE_URL ?>/workorder/store" method="POST">
                    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="fas fa-user me-2 text-primary"></i> Data Pelanggan</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Nama Lengkap Pelanggan <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" class="form-control" required placeholder="Contoh: Hendra Wijaya">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" name="customer_phone" class="form-control" required placeholder="Contoh: 081234567890">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Alamat Rumah</label>
                            <input type="text" name="customer_address" class="form-control" placeholder="Contoh: Jl. Sudirman No. 10">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="customer_email" class="form-control" placeholder="opsional@gmail.com">
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3 mt-4"><i class="fas fa-car me-2 text-primary"></i> Data Kendaraan</h5>
                    <div class="row mb-3">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Plat Nomor <span class="text-danger">*</span></label>
                            <input type="text" name="license_plate" class="form-control text-uppercase" placeholder="B 1234 ABC" required>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Merk</label>
                            <input type="text" name="brand" class="form-control" placeholder="Toyota / Honda / Suzuki" value="Toyota">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Model / Tipe</label>
                            <input type="text" name="model" class="form-control" placeholder="Avanza / Brio / Xpander" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Odometer Saat Masuk (KM)</label>
                            <input type="number" name="odometer" class="form-control" placeholder="Contoh: 45000">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tugaskan Mekanik</label>
                            <select name="mechanic_id" class="form-select">
                                <option value="">-- Pilih Mekanik --</option>
                                <?php foreach ($mechanics as $m): ?>
                                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3 mt-4"><i class="fas fa-tools me-2 text-primary"></i> Layanan Awal & Keluhan</h5>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Paket Servis Awal</label>
                        <select name="service_id" class="form-select">
                            <option value="">-- Pilih Paket Layanan (Opsional) --</option>
                            <?php foreach ($services as $svc): ?>
                                <option value="<?= $svc['id'] ?>">
                                    <?= htmlspecialchars($svc['name']) ?> (<?= formatRupiah($svc['price']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keluhan Pelanggan / Catatan Masuk</label>
                        <textarea name="progress_notes" class="form-control" rows="3" placeholder="Tuliskan keluhan atau instruksi kerja dari pemilik kendaraan..."></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/workorder" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i> Terbitkan Work Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
