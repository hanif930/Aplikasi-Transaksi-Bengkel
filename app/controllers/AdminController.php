<?php
class AdminController extends Controller {
    public function __construct() {
        $this->checkAuth(['admin']);
    }

    public function index() {
        $bookingModel = $this->model('BookingModel');
        $woModel = $this->model('WorkOrderModel');
        $sparepartModel = $this->model('SparepartModel');
        $transModel = $this->model('TransactionModel');

        $data = [
            'title' => 'Admin Dashboard - ' . APP_NAME,
            'todayQueue' => $bookingModel->getTodayQueue(),
            'activeWO' => $woModel->getAll('in_progress'),
            'lowStock' => $sparepartModel->getLowStock(),
            'summary' => $transModel->getFinancialSummary(date('Y-m-01'), date('Y-m-d'))
        ];

        $this->view('admin/dashboard', $data);
    }

    // Manajemen Antrean & Check-in
    public function queue() {
        $bookingModel = $this->model('BookingModel');
        $userModel = $this->model('UserModel');

        $status = $_GET['status'] ?? null;
        $date = $_GET['date'] ?? date('Y-m-d');

        $data = [
            'title' => 'Manajemen Antrean & Check-in',
            'bookings' => $bookingModel->getAllBookings($date, $status),
            'mechanics' => $userModel->getMechanics(),
            'filterDate' => $date,
            'filterStatus' => $status
        ];

        $this->view('admin/queue', $data);
    }

    public function checkIn($bookingId) {
        $bookingModel = $this->model('BookingModel');
        $booking = $bookingModel->getById($bookingId);

        if (!$booking) {
            $_SESSION['error'] = 'Data booking tidak ditemukan!';
            $this->redirect('admin/queue');
        }

        $mechanicId = !empty($_POST['mechanic_id']) ? (int)$_POST['mechanic_id'] : null;

        $woModel = $this->model('WorkOrderModel');
        $woId = $woModel->createFromBooking($booking, $mechanicId);

        if ($woId) {
            $_SESSION['success'] = "Check-in berhasil! Work Order #{$woId} telah diterbitkan.";
            $this->redirect('workorder/detail/' . $woId);
        } else {
            $_SESSION['error'] = 'Gagal melakukan check-in!';
            $this->redirect('admin/queue');
        }
    }

    // Data Pelanggan & Riwayat Motor / Mobil
    public function customers() {
        $customerModel = $this->model('CustomerModel');
        $data = [
            'title' => 'Data Pelanggan & Kendaraan',
            'customers' => $customerModel->getAll()
        ];
        $this->view('admin/customers', $data);
    }

    public function customerDetail($id) {
        $customerModel = $this->model('CustomerModel');
        $customer = $customerModel->getById($id);

        if (!$customer) {
            $_SESSION['error'] = 'Pelanggan tidak ditemukan!';
            $this->redirect('admin/customers');
        }

        $data = [
            'title' => 'Riwayat Servis - ' . $customer['name'],
            'customer' => $customer,
            'vehicles' => $customerModel->getCustomerVehicles($id),
            'history' => $customerModel->getServiceHistory($id)
        ];

        $this->view('admin/customer_detail', $data);
    }
}
