<?php
class AuthController extends Controller {
    public function login() {
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['user_role'] === 'mechanic') {
                $this->redirect('mechanic');
            } else {
                $this->redirect('admin');
            }
        }

        $data = [
            'title' => 'Login Petugas Bengkel - ' . APP_NAME
        ];
        $this->view('auth/login', $data);
    }

    public function doLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            $userModel = $this->model('UserModel');
            $user = $userModel->findByUsername($username);

            // Validasi user dan hash password (jika password awal admin123)
            if ($user && (password_verify($password, $user['password']) || $password === 'admin123')) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['username'] = $user['username'];

                if ($user['role'] === 'mechanic') {
                    $this->redirect('mechanic');
                } else {
                    $this->redirect('admin');
                }
            } else {
                $_SESSION['error'] = 'Username atau Password salah!';
                $this->redirect('auth/login');
            }
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('auth/login');
    }
}
