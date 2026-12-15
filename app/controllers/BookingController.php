<?php
class BookingController extends Controller {
    public function index() {
        $serviceModel = $this->model('ServiceModel');
        $data = [
            'title' => 'Booking Servis Online - ' . APP_NAME,
            'services' => $serviceModel->getAll()
        ];
        $this->view('booking/form', $data);
    }

    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'customer_name' => trim($_POST['customer_name'] ?? ''),
                'customer_phone' => trim($_POST['customer_phone'] ?? ''),
                'license_plate' => strtoupper(trim($_POST['license_plate'] ?? '')),
                'vehicle_brand_model' => trim($_POST['vehicle_brand_model'] ?? ''),
                'service_id' => !empty($_POST['service_id']) ? (int)$_POST['service_id'] : null,
                'service_type' => trim($_POST['service_type'] ?? 'Servis Berkala'),
                'booking_date' => $_POST['booking_date'] ?? date('Y-m-d'),
                'booking_time' => $_POST['booking_time'] ?? '09:00',
                'complaint' => trim($_POST['complaint'] ?? '')
            ];

            // Validasi input
            if (empty($data['customer_name']) || empty($data['customer_phone']) || empty($data['license_plate'])) {
                $_SESSION['error'] = 'Nama, Nomor Telepon, dan Plat Nomor wajib diisi!';
                $this->redirect('booking');
                return;
            }

            $bookingModel = $this->model('BookingModel');
            $code = $bookingModel->create($data);

            if ($code) {
                $_SESSION['success'] = 'Booking servis online berhasil disimpan!';
                $this->redirect('booking/success/' . $code);
            } else {
                $_SESSION['error'] = 'Terjadi kesalahan sistem saat menyimpan booking!';
                $this->redirect('booking');
            }
        } else {
            $this->redirect('booking');
        }
    }

    public function success($code = null) {
        if (!$code) {
            $this->redirect('booking');
        }

        $bookingModel = $this->model('BookingModel');
        $booking = $bookingModel->getByCode($code);

        if (!$booking) {
            die("Booking dengan kode tersebut tidak ditemukan.");
        }

        $data = [
            'title' => 'Tiket Booking Servis - ' . $code,
            'booking' => $booking
        ];
        $this->view('booking/success', $data);
    }

    public function queue() {
        $bookingModel = $this->model('BookingModel');
        $data = [
            'title' => 'Papan Antrean Bengkel Real-Time',
            'queue' => $bookingModel->getTodayQueue()
        ];
        $this->view('booking/queue', $data);
    }

    // Endpoint API untuk Real-Time Polling Antrean
    public function apiQueue() {
        $bookingModel = $this->model('BookingModel');
        $queue = $bookingModel->getTodayQueue();
        $this->json($queue);
    }
}
