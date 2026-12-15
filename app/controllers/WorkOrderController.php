<?php
class WorkOrderController extends Controller {
    public function __construct() {
        // Mekanik juga butuh akses beberapa bagian bila diizinkan, default admin
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }
    }

    public function index() {
        $woModel = $this->model('WorkOrderModel');
        $status = $_GET['status'] ?? null;

        $data = [
            'title' => 'Daftar Work Order (SPK)',
            'workOrders' => $woModel->getAll($status),
            'selectedStatus' => $status
        ];

        $this->view('work_orders/index', $data);
    }

    public function create() {
        $this->checkAuth(['admin']);
        $userModel = $this->model('UserModel');
        $serviceModel = $this->model('ServiceModel');

        $data = [
            'title' => 'Buat Work Order Baru (Check-in Langsung)',
            'mechanics' => $userModel->getMechanics(),
            'services' => $serviceModel->getAll()
        ];

        $this->view('work_orders/create', $data);
    }

    public function store() {
        $this->checkAuth(['admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $woModel = $this->model('WorkOrderModel');
            $data = [
                'customer_name' => trim($_POST['customer_name'] ?? ''),
                'customer_phone' => trim($_POST['customer_phone'] ?? ''),
                'customer_email' => trim($_POST['customer_email'] ?? ''),
                'customer_address' => trim($_POST['customer_address'] ?? ''),
                'license_plate' => strtoupper(trim($_POST['license_plate'] ?? '')),
                'brand' => trim($_POST['brand'] ?? 'Toyota'),
                'model' => trim($_POST['model'] ?? ''),
                'odometer' => (int)($_POST['odometer'] ?? 0),
                'mechanic_id' => !empty($_POST['mechanic_id']) ? (int)$_POST['mechanic_id'] : null,
                'progress_notes' => trim($_POST['progress_notes'] ?? '')
            ];

            $woId = $woModel->createDirect($data);
            if ($woId) {
                // Jika dipilih service awal
                if (!empty($_POST['service_id'])) {
                    $serviceModel = $this->model('ServiceModel');
                    $svc = $serviceModel->getById($_POST['service_id']);
                    if ($svc) {
                        $woModel->addServiceItem($woId, $svc['id'], $svc['name'], $svc['price']);
                    }
                }

                $_SESSION['success'] = 'Work Order berhasil dibuat!';
                $this->redirect('workorder/detail/' . $woId);
            } else {
                $_SESSION['error'] = 'Gagal membuat Work Order!';
                $this->redirect('workorder/create');
            }
        }
    }

    public function detail($id) {
        $woModel = $this->model('WorkOrderModel');
        $serviceModel = $this->model('ServiceModel');
        $sparepartModel = $this->model('SparepartModel');
        $userModel = $this->model('UserModel');
        $transModel = $this->model('TransactionModel');

        $wo = $woModel->getById($id);
        if (!$wo) {
            $_SESSION['error'] = 'Work Order tidak ditemukan!';
            $this->redirect('workorder');
        }

        $data = [
            'title' => 'Detail Work Order - ' . $wo['wo_number'],
            'wo' => $wo,
            'services' => $woModel->getServices($id),
            'spareparts' => $woModel->getSpareparts($id),
            'serviceList' => $serviceModel->getAll(),
            'sparepartList' => $sparepartModel->getAll(),
            'mechanics' => $userModel->getMechanics(),
            'transaction' => $transModel->getByWorkOrderId($id)
        ];

        $this->view('work_orders/detail', $data);
    }

    public function addService() {
        $this->checkAuth(['admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $woId = (int)$_POST['work_order_id'];
            $serviceId = !empty($_POST['service_id']) ? (int)$_POST['service_id'] : null;
            $name = trim($_POST['service_name'] ?? '');
            $price = (float)($_POST['price'] ?? 0);

            if ($serviceId) {
                $serviceModel = $this->model('ServiceModel');
                $svc = $serviceModel->getById($serviceId);
                if ($svc) {
                    $name = $svc['name'];
                    if (empty($price)) $price = $svc['price'];
                }
            }

            $woModel = $this->model('WorkOrderModel');
            $woModel->addServiceItem($woId, $serviceId, $name, $price);
            $_SESSION['success'] = 'Item layanan jasa berhasil ditambahkan!';
            $this->redirect('workorder/detail/' . $woId);
        }
    }

    public function removeService($itemId, $woId) {
        $this->checkAuth(['admin']);
        $woModel = $this->model('WorkOrderModel');
        $woModel->removeServiceItem($itemId);
        $_SESSION['success'] = 'Item layanan jasa dihapus!';
        $this->redirect('workorder/detail/' . $woId);
    }

    public function addSparepart() {
        $this->checkAuth(['admin', 'mechanic']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $woId = (int)$_POST['work_order_id'];
            $sparepartId = (int)$_POST['sparepart_id'];
            $qty = (int)$_POST['qty'];

            if ($qty <= 0) {
                $_SESSION['error'] = 'Jumlah part harus lebih dari 0!';
                $this->redirect('workorder/detail/' . $woId);
                return;
            }

            $woModel = $this->model('WorkOrderModel');
            $res = $woModel->addSparepartItem($woId, $sparepartId, $qty, $_SESSION['user_id'] ?? null);

            if ($res) {
                $_SESSION['success'] = 'Spare part berhasil ditambahkan & stok dipotong!';
            } else {
                $_SESSION['error'] = 'Stok spare part tidak mencukupi!';
            }
            $this->redirect('workorder/detail/' . $woId);
        }
    }

    public function removeSparepart($itemId, $woId) {
        $this->checkAuth(['admin']);
        $woModel = $this->model('WorkOrderModel');
        $woModel->removeSparepartItem($itemId, $_SESSION['user_id'] ?? null);
        $_SESSION['success'] = 'Item spare part dihapus dan stok dikembalikan!';
        $this->redirect('workorder/detail/' . $woId);
    }

    public function updateProgress() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $woId = (int)$_POST['work_order_id'];
            $status = $_POST['status'];
            $notes = trim($_POST['progress_notes'] ?? '');
            $mechanicId = !empty($_POST['mechanic_id']) ? (int)$_POST['mechanic_id'] : null;

            $woModel = $this->model('WorkOrderModel');
            $woModel->updateStatus($woId, $status, $notes, $mechanicId);

            $_SESSION['success'] = 'Status pengerjaan berhasil diperbarui!';
            if ($_SESSION['user_role'] === 'mechanic') {
                $this->redirect('mechanic');
            } else {
                $this->redirect('workorder/detail/' . $woId);
            }
        }
    }

    // Cetak Nota atau Invoice Kasir
    public function invoice($id) {
        $woModel = $this->model('WorkOrderModel');
        $transModel = $this->model('TransactionModel');

        $wo = $woModel->getById($id);
        if (!$wo) {
            die("Work order tidak ditemukan.");
        }

        $trans = $transModel->getByWorkOrderId($id);

        $data = [
            'title' => 'Invoice / Nota Servis - ' . $wo['wo_number'],
            'wo' => $wo,
            'services' => $woModel->getServices($id),
            'spareparts' => $woModel->getSpareparts($id),
            'transaction' => $trans
        ];

        $this->view('work_orders/invoice', $data);
    }

    public function pay() {
        $this->checkAuth(['admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $woId = (int)$_POST['work_order_id'];
            $total = (float)$_POST['total_amount'];
            $paid = (float)$_POST['paid_amount'];
            $method = $_POST['payment_method'] ?? 'cash';

            if ($paid < $total) {
                $_SESSION['error'] = 'Jumlah uang pembayaran kurang!';
                $this->redirect('workorder/invoice/' . $woId);
                return;
            }

            $change = $paid - $total;
            $woModel = $this->model('WorkOrderModel');
            $wo = $woModel->getById($woId);

            $transModel = $this->model('TransactionModel');
            $data = [
                'work_order_id' => $woId,
                'customer_name' => $wo['customer_name'],
                'total_amount' => $total,
                'paid_amount' => $paid,
                'change_amount' => $change,
                'payment_method' => $method
            ];

            $res = $transModel->createPayment($data);
            if ($res) {
                $_SESSION['success'] = 'Pembayaran berhasil diproses dan invoice diterbitkan!';
            } else {
                $_SESSION['error'] = 'Gagal memproses pembayaran!';
            }
            $this->redirect('workorder/invoice/' . $woId);
        }
    }
}
