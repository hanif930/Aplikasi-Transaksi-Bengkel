<?php
class MechanicController extends Controller {
    public function __construct() {
        $this->checkAuth(['mechanic', 'admin']);
    }

    // Tampilan Tugas Mekanik
    public function index() {
        $mechanicId = $_SESSION['user_id'];
        $woModel = $this->model('WorkOrderModel');

        $data = [
            'title' => 'Tugas Pengerjaan Mekanik',
            'myTasks' => $woModel->getByMechanic($mechanicId),
            'mechanicName' => $_SESSION['user_name']
        ];

        $this->view('mechanic/index', $data);
    }

    // Upgrade Progres Kerja
    public function task($id) {
        $woModel = $this->model('WorkOrderModel');
        $sparepartModel = $this->model('SparepartModel');

        $wo = $woModel->getById($id);
        if (!$wo) {
            $_SESSION['error'] = 'Tugas work order tidak ditemukan!';
            $this->redirect('mechanic');
        }

        $data = [
            'title' => 'Update Progres Servis - ' . $wo['wo_number'],
            'wo' => $wo,
            'services' => $woModel->getServices($id),
            'spareparts' => $woModel->getSpareparts($id),
            'sparepartList' => $sparepartModel->getAll()
        ];

        $this->view('mechanic/update', $data);
    }
}
