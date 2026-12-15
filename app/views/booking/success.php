<?php require_once '../app/views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-lg border-0 text-center">
            <div class="card-body p-4 p-md-5">
                <div class="text-success mb-3">
                    <i class="fas fa-check-circle fa-4x"></i>
                </div>
                <h3 class="fw-bold text-dark">Booking Berhasil Didaftarkan!</h3>
                <p class="text-secondary">Simpan kode booking dan nomor antrean Anda berikut saat tiba di bengkel.</p>

                <div class="bg-light border rounded-3 p-3 my-4">
                    <small class="text-muted text-uppercase fw-bold">Nomor Antrean Anda</small>
                    <div class="display-3 fw-bold text-primary my-1">
                        #<?= $booking['queue_number'] ?? '1' ?>
                    </div>
                    <span class="badge bg-dark fs-6 py-2 px-3"><?= htmlspecialchars($booking['booking_code']) ?></span>
                </div>

                <div class="text-start bg-white border rounded-3 p-3 mb-4 small">
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Nama Pelanggan:</div>
                        <div class="col-7 fw-bold"><?= htmlspecialchars($booking['customer_name']) ?></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Nomor WhatsApp:</div>
                        <div class="col-7"><?= htmlspecialchars($booking['customer_phone']) ?></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Plat Nomor:</div>
                        <div class="col-7 fw-bold text-primary"><?= htmlspecialchars($booking['license_plate']) ?></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Tipe Kendaraan:</div>
                        <div class="col-7"><?= htmlspecialchars($booking['vehicle_brand_model']) ?></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Layanan:</div>
                        <div class="col-7 fw-semibold"><?= htmlspecialchars($booking['service_type']) ?></div>
                    </div>
                    <div class="row">
                        <div class="col-5 text-muted">Jadwal Kedatangan:</div>
                        <div class="col-7"><?= formatDateOnly($booking['booking_date']) ?> jam <?= substr($booking['booking_time'], 0, 5) ?> WIB</div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <button onclick="window.print()" class="btn btn-outline-secondary">
                        <i class="fas fa-print me-1"></i> Cetak Bukti Booking
                    </button>
                    <a href="<?= BASE_URL ?>/booking/queue" class="btn btn-primary">
                        <i class="fas fa-tv me-1"></i> Lihat Status Antrean Live
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
