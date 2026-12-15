<?php
class HomeController extends Controller {
    public function index() {
        $serviceModel = $this->model('ServiceModel');
        $bookingModel = $this->model('BookingModel');

        $data = [
            'title' => 'Selamat Datang di ' . APP_NAME,
            'services' => $serviceModel->getAll(),
            'todayQueue' => $bookingModel->getTodayQueue()
        ];

        $this->view('home/index', $data);
    }
}
