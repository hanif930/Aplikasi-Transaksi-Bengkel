<?php
// Core Controller Base
class Controller {
    public function view($view, $data = []) {
        // Ekstrak data agar dapat diakses langsung sebagai variabel di view
        extract($data);
        
        $viewFile = '../app/views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View <b>{$view}</b> tidak ditemukan!");
        }
    }

    public function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    public function redirect($url) {
        header('Location: ' . BASE_URL . '/' . ltrim($url, '/'));
        exit;
    }

    public function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function checkAuth($allowedRoles = ['admin']) {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }

        if (!in_array($_SESSION['user_role'], $allowedRoles)) {
            die("<h3>Akses Ditolak: Anda tidak memiliki izin untuk mengakses halaman ini.</h3>");
        }
    }
}
