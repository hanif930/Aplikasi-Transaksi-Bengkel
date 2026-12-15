<?php require_once '../app/views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0 fw-bold"><i class="fas fa-calendar-alt me-2"></i> Form Booking Servis Online</h4>
                <small>Silakan lengkapi formulir di bawah ini untuk pendaftaran servis kendaraan Anda.</small>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASE_URL ?>/booking/submit" method="POST">
                    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="fas fa-user me-2 text-primary"></i> Data Pelanggan</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" class="form-control" placeholder="Contoh: Hendra Wijaya" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" name="customer_phone" class="form-control" placeholder="Contoh: 081234567890" required>
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3 mt-4"><i class="fas fa-car me-2 text-primary"></i> Data Kendaraan</h5>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Nomor Polisi (Plat Nomor) <span class="text-danger">*</span></label>
                            <input type="text" name="license_plate" class="form-control text-uppercase" placeholder="Contoh: B 1234 ABC" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Merk & Tipe Kendaraan <span class="text-danger">*</span></label>
                            <input type="text" name="vehicle_brand_model" class="form-control" placeholder="Contoh: Toyota Avanza 1.3 / Honda Vario" required>
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3 mt-4"><i class="fas fa-tools me-2 text-primary"></i> Jadwal & Pilihan Layanan</h5>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Pilih Layanan Utama</label>
                            <select name="service_id" id="service_select" class="form-select" onchange="updateServiceType(this)">
                                <option value="">-- Pilih Paket Layanan (Opsional) --</option>
                                <?php foreach ($services as $svc): ?>
                                    <option value="<?= $svc['id'] ?>" data-name="<?= htmlspecialchars($svc['name']) ?>">
                                        <?= htmlspecialchars($svc['name']) ?> (<?= formatRupiah($svc['price']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" name="service_type" id="service_type_input" value="Servis Berkala Umum">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label fw-semibold">Tanggal Servis</label>
                            <input type="date" name="booking_date" class="form-control" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label fw-semibold">Jam Kedatangan</label>
                            <select name="booking_time" class="form-select" required>
                                <option value="08:30:00">08:30 WIB</option>
                                <option value="09:30:00" selected>09:30 WIB</option>
                                <option value="10:30:00">10:30 WIB</option>
                                <option value="11:30:00">11:30 WIB</option>
                                <option value="13:30:00">13:30 WIB</option>
                                <option value="14:30:00">14:30 WIB</option>
                                <option value="15:30:00">15:30 WIB</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keluhan atau Catatan Tambahan Kendaraan</label>
                        <textarea name="complaint" class="form-control" rows="3" placeholder="Contoh: Bunyi berdecit saat mengerem, tarikan agak berat di tanjakan..."></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                            <i class="fas fa-paper-plane me-2"></i> Konfirmasi Booking Servis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateServiceType(select) {
    const selectedOption = select.options[select.selectedIndex];
    const hiddenInput = document.getElementById('service_type_input');
    if (selectedOption.value) {
        hiddenInput.value = selectedOption.getAttribute('data-name');
    } else {
        hiddenInput.value = 'Servis Berkala Umum';
    }
}
</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
