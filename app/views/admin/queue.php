<?php require_once '../app/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-users-cog text-primary me-2"></i> Manajemen Antrean & Check-in</h2>
        <p class="text-secondary mb-0">Kelola booking online, proses check-in kendaraan saat tiba, dan terbitkan Work Order.</p>
    </div>
    <form method="GET" class="d-flex gap-2">
        <input type="date" name="date" class="form-control" value="<?= $filterDate ?>" onchange="this.form.submit()">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="booked" <?= $filterStatus === 'booked' ? 'selected' : '' ?>>Menunggu Check-in</option>
            <option value="checked_in" <?= $filterStatus === 'checked_in' ? 'selected' : '' ?>>Sudah Check-in</option>
            <option value="in_progress" <?= $filterStatus === 'in_progress' ? 'selected' : '' ?>>Dikerjakan</option>
            <option value="completed" <?= $filterStatus === 'completed' ? 'selected' : '' ?>>Selesai</option>
        </select>
    </form>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No. Antre</th>
                        <th>Kode Booking</th>
                        <th>Pelanggan</th>
                        <th>No. Polisi & Kendaraan</th>
                        <th>Layanan Diminta</th>
                        <th>Jadwal Kedatangan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi / Check-in</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 text-secondary"></i>
                                <p class="mb-0">Tidak ada data booking pada tanggal yang dipilih.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td><span class="badge bg-secondary fs-6">#<?= $b['queue_number'] ?></span></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($b['booking_code']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($b['customer_name']) ?></strong><br>
                                    <small class="text-muted"><i class="fas fa-phone-alt me-1"></i> <?= htmlspecialchars($b['customer_phone']) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($b['license_plate']) ?></span><br>
                                    <small><?= htmlspecialchars($b['vehicle_brand_model']) ?></small>
                                </td>
                                <td>
                                    <?= htmlspecialchars($b['service_type']) ?><br>
                                    <?php if (!empty($b['complaint'])): ?>
                                        <small class="text-danger"><i class="fas fa-info-circle me-1"></i> <?= htmlspecialchars(substr($b['complaint'], 0, 35)) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= formatDateOnly($b['booking_date']) ?><br>
                                    <small class="text-muted"><?= substr($b['booking_time'], 0, 5) ?> WIB</small>
                                </td>
                                <td><?= getStatusBadge($b['status']) ?></td>
                                <td class="text-center">
                                    <?php if ($b['status'] === 'booked'): ?>
                                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#checkInModal<?= $b['id'] ?>">
                                            <i class="fas fa-check-circle me-1"></i> Check-in & Terbitkan SPK
                                        </button>

                                        <!-- Modal Check-in -->
                                        <div class="modal fade" id="checkInModal<?= $b['id'] ?>" tabindex="-1">
                                            <div class="modal-dialog text-start">
                                                <div class="modal-content">
                                                    <form action="<?= BASE_URL ?>/admin/checkIn/<?= $b['id'] ?>" method="POST">
                                                        <div class="modal-header bg-success text-white">
                                                            <h5 class="modal-title"><i class="fas fa-car me-2"></i> Proses Check-in Kendaraan</h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Konfirmasi kedatangan unit: <strong><?= htmlspecialchars($b['license_plate']) ?></strong> (<?= htmlspecialchars($b['customer_name']) ?>)</p>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Tugaskan Mekanik (Opsional)</label>
                                                                <select name="mechanic_id" class="form-select">
                                                                    <option value="">-- Pilih Mekanik --</option>
                                                                    <?php foreach ($mechanics as $m): ?>
                                                                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-success">Check-in Sekarang</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-success small fw-semibold"><i class="fas fa-check-double me-1"></i> Telah di-check-in</span>
                                    <?php endif; ?>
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
