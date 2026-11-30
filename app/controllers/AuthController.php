<?php
/**
 * AuthController (Manajemen Login & Logout)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function loginForm(): void {
        if (Auth::check()) {
            $this->redirectBasedOnRole(Auth::role());
        }
        $this->view('auth/login', [
            'title' => 'Login - Klinik Gigi Dinda Dental Smile Jambi'
        ]);
    }

    public function login(): void {
        $this->requirePostWithCsrf();

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            Helper::setFlash('error', 'Username dan password wajib diisi.');
            $this->redirect('login');
        }

        $user = $this->userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            Helper::setFlash('error', 'Username atau password salah.');
            $this->redirect('login');
        }

        if ($user['status'] !== 'aktif') {
            Helper::setFlash('error', 'Akun Anda dinonaktifkan. Hubungi Administrator.');
            $this->redirect('login');
        }

        // Login sukses
        Auth::login($user);
        Helper::setFlash('success', 'Selamat datang kembali, ' . $user['nama']);
        $this->redirectBasedOnRole($user['role']);
    }

    public function logoutForm(): void {
        $this->view('auth/logout', [
            'title' => 'Konfirmasi Logout - Klinik Gigi Dinda Dental Smile Jambi'
        ]);
    }

    public function logout(): void {
        $this->requirePostWithCsrf();
        Auth::logout();
        Helper::setFlash('success', 'Anda telah berhasil logout.');
        $this->redirect('login');
    }

    private function redirectBasedOnRole(string $role): void {
        if ($role === 'admin') {
            $this->redirect('dashboard/admin');
        } else {
            $this->redirect('dashboard/dokter');
        }
    }
}
