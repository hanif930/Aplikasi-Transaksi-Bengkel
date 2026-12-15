<?php require_once '../app/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-boxes text-primary me-2"></i> Manajemen Spare Part & Stok</h2>
        <p class="text-secondary mb-0">Kelola inventaris suku cadang, pantau level stok, dan harga jual/beli.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/sparepart/create" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Tambah Part Baru
        </a>
        <a href="<?= BASE_URL ?>/sparepart/mutation" class="btn btn-outline-dark">
            <i class="fas fa-exchange-alt me-1"></i> Mutasi Masuk/Keluar
        </a>
    </div>
</div>

<!-- Alert Stok Kritis -->
<?php if (!empty($lowStock)): ?>
    <div class="alert alert-warning border-warning d-flex align-items-center mb-4" role="alert">
        <i class="fas fa-exclamation-triangle fa-2x text-warning me-3"></i>
        <div>
            <strong>Peringatan Level Stok!</strong> Terdapat <strong><?= count($lowStock) ?> item</strong> suku cadang yang stoknya berada di bawah atau sama dengan batas minimum stok. Harap segera lakukan restock barang masuk.
        </div>
    </div>
<?php endif; ?>

<!-- Pencarian & Filter -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/sparepart" class="row g-2">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="q" class="form-control" placeholder="Cari nama spare part, kode part, atau kategori..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Part</th>
                        <th>Nama Spare Part</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Min. Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($spareparts)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">Tidak ada data spare part ditemukan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($spareparts as $p): ?>
                            <tr>
                                <td class="fw-bold font-monospace"><?= htmlspecialchars($p['code']) ?></td>
                                <td>
                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($p['name']) ?></span>
                                </td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($p['category']) ?></span></td>
                                <td class="text-end text-muted"><?= formatRupiah($p['buy_price']) ?></td>
                                <td class="text-end fw-bold text-success"><?= formatRupiah($p['sell_price']) ?></td>
                                <td class="text-center">
                                    <?php if ($p['stock'] <= $p['min_stock']): ?>
                                        <span class="badge bg-danger fs-6"><?= $p['stock'] ?> <?= $p['unit'] ?> (Kritis)</span>
                                    <?php else: ?>
                                        <span class="badge bg-success fs-6"><?= $p['stock'] ?> <?= $p['unit'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-muted"><?= $p['min_stock'] ?> <?= $p['unit'] ?></td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= BASE_URL ?>/sparepart/edit/<?= $p['id'] ?>" class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/sparepart/delete/<?= $p['id'] ?>" class="btn btn-outline-danger" title="Hapus" onclick="return confirm('Hapus spare part ini?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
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
