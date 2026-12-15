<?php
class SparepartController extends Controller {
    public function __construct() {
        $this->checkAuth(['admin']);
    }

    public function index() {
        $sparepartModel = $this->model('SparepartModel');
        $keyword = $_GET['q'] ?? null;

        $data = [
            'title' => 'Manajemen Spare Part & Stok',
            'spareparts' => $sparepartModel->getAll($keyword),
            'lowStock' => $sparepartModel->getLowStock(),
            'keyword' => $keyword
        ];

        $this->view('sparepart/index', $data);
    }

    public function create() {
        $data = ['title' => 'Tambah Spare Part Baru'];
        $this->view('sparepart/form', $data);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sparepartModel = $this->model('SparepartModel');
            $data = [
                'code' => strtoupper(trim($_POST['code'] ?? '')),
                'name' => trim($_POST['name'] ?? ''),
                'category' => trim($_POST['category'] ?? 'Umum'),
                'buy_price' => (float)$_POST['buy_price'],
                'sell_price' => (float)$_POST['sell_price'],
                'stock' => (int)$_POST['stock'],
                'min_stock' => (int)$_POST['min_stock'],
                'unit' => trim($_POST['unit'] ?? 'Pcs')
            ];

            if ($sparepartModel->create($data)) {
                // Catat mutasi awal jika stok > 0
                if ($data['stock'] > 0) {
                    $newId = (new Database())->query("SELECT id FROM spareparts WHERE code = :code");
                    // atau catat di mutasi
                }
                $_SESSION['success'] = 'Spare part berhasil ditambahkan!';
                $this->redirect('sparepart');
            } else {
                $_SESSION['error'] = 'Gagal menyimpan spare part. Pastikan kode part unik!';
                $this->redirect('sparepart/create');
            }
        }
    }

    public function edit($id) {
        $sparepartModel = $this->model('SparepartModel');
        $part = $sparepartModel->getById($id);
        if (!$part) {
            $_SESSION['error'] = 'Spare part tidak ditemukan!';
            $this->redirect('sparepart');
        }

        $data = [
            'title' => 'Edit Spare Part - ' . $part['name'],
            'part' => $part
        ];
        $this->view('sparepart/form', $data);
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sparepartModel = $this->model('SparepartModel');
            $data = [
                'code' => strtoupper(trim($_POST['code'] ?? '')),
                'name' => trim($_POST['name'] ?? ''),
                'category' => trim($_POST['category'] ?? 'Umum'),
                'buy_price' => (float)$_POST['buy_price'],
                'sell_price' => (float)$_POST['sell_price'],
                'stock' => (int)$_POST['stock'],
                'min_stock' => (int)$_POST['min_stock'],
                'unit' => trim($_POST['unit'] ?? 'Pcs')
            ];

            if ($sparepartModel->update($id, $data)) {
                $_SESSION['success'] = 'Spare part berhasil diperbarui!';
                $this->redirect('sparepart');
            } else {
                $_SESSION['error'] = 'Gagal memperbarui spare part!';
                $this->redirect('sparepart/edit/' . $id);
            }
        }
    }

    public function delete($id) {
        $sparepartModel = $this->model('SparepartModel');
        try {
            $sparepartModel->delete($id);
            $_SESSION['success'] = 'Spare part berhasil dihapus!';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Spare part tidak dapat dihapus karena sudah memiliki riwayat mutasi/transaksi!';
        }
        $this->redirect('sparepart');
    }

    // Pencatatan Barang Masuk & Keluar (Mutasi Inventaris)
    public function mutation() {
        $mutationModel = $this->model('InventoryMutationModel');
        $sparepartModel = $this->model('SparepartModel');

        $data = [
            'title' => 'Pencatatan Barang Masuk & Keluar',
            'mutations' => $mutationModel->getAll(),
            'spareparts' => $sparepartModel->getAll()
        ];

        $this->view('sparepart/mutation', $data);
    }

    public function recordMutation() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sparepartId = (int)$_POST['sparepart_id'];
            $type = $_POST['type']; // 'in' atau 'out'
            $qty = (int)$_POST['qty'];
            $notes = trim($_POST['notes'] ?? '');
            $ref = trim($_POST['reference_no'] ?? '');

            if ($qty <= 0) {
                $_SESSION['error'] = 'Jumlah barang harus lebih dari 0!';
                $this->redirect('sparepart/mutation');
                return;
            }

            $mutationModel = $this->model('InventoryMutationModel');
            $res = $mutationModel->recordMutation($sparepartId, $type, $qty, $notes, $ref, $_SESSION['user_id'] ?? null);

            if ($res) {
                $_SESSION['success'] = 'Mutasi barang (' . ($type === 'in' ? 'Masuk' : 'Keluar') . ') berhasil dicatat!';
            } else {
                $_SESSION['error'] = 'Gagal mencatat mutasi!';
            }
            $this->redirect('sparepart/mutation');
        }
    }
}
