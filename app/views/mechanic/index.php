<?php require_once '../app/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-user-shield text-primary me-2"></i> Dashboard Mekanik: <?= htmlspecialchars($mechanicName) ?></h2>
        <p class="text-secondary mb-0">Daftar tugas servis kendaraan yang ditugaskan kepada Anda. Perbarui progres kerja secara berkala.</p>
    </div>
</div>

<div class="row">
    <?php if (empty($myTasks)): ?>
        <div class="col-12 text-center py-5">
            <div class="card shadow-sm border-0 p-5">
                <i class="fas fa-smile-beam fa-4x text-success mb-3"></i>
                <h4 class="fw-bold">Tidak Ada Tugas Tertunda</h4>
                <p class="text-muted">Semua kendaraan servis yang ditugaskan kepada Anda telah selesai dikerjakan.</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($myTasks as $task): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0 border-top border-4 border-primary">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-dark">#<?= $task['wo_number'] ?></span>
                            <?= getStatusBadge($task['status']) ?>
                        </div>
                        <h4 class="card-title fw-bold text-dark mt-2 mb-1"><?= htmlspecialchars($task['license_plate']) ?></h4>
                        <p class="text-muted mb-2"><i class="fas fa-car me-1"></i> <?= htmlspecialchars($task['brand'] . ' ' . $task['model']) ?></p>
                        
                        <div class="bg-light p-3 rounded mb-3 small flex-grow-1">
                            <div class="mb-1"><strong>Pelanggan:</strong> <?= htmlspecialchars($task['customer_name']) ?></div>
                            <div><strong>Catatan Progres:</strong> <?= htmlspecialchars($task['progress_notes'] ?? 'Belum ada catatan.') ?></div>
                        </div>

                        <a href="<?= BASE_URL ?>/mechanic/task/<?= $task['id'] ?>" class="btn btn-primary w-100 mt-auto">
                            <i class="fas fa-tools me-1"></i> Update Progres & Part
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
