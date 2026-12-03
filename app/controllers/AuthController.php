<?php
class AuthController extends Controller {
    private User $user;

    public function __construct() {
        $this->user = $this->model('User');
    }

    public function login(): void {
        if (sudah_login()) {
            $this->redirect('index.php?page=dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                set_flash('error', 'Email dan password wajib diisi.');
                $this->redirect('index.php?page=auth&aksi=login');
            }

            $data = $this->user->cariByEmail($email);

            if (!$data || !password_verify($password, $data['password'])) {
                set_flash('error', 'Email atau password salah.');
                $this->redirect('index.php?page=auth&aksi=login');
            }

            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'    => $data['id'],
                'nama'  => $data['nama'],
                'email' => $data['email'],
                'role'  => $data['role'],
            ];

            $this->redirect('index.php?page=dashboard');
        }

        $this->view('auth/login', ['judul' => 'Login']);
    }

    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama      = trim($_POST['nama'] ?? '');
            $email     = trim($_POST['email'] ?? '');
            $password  = $_POST['password'] ?? '';
            $konfirmasi = $_POST['konfirmasi'] ?? '';

            $error = null;
            if (mb_strlen($nama) < 3) {
                $error = 'Nama minimal 3 karakter.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Format email tidak valid.';
            } elseif (strlen($password) < 8) {
                $error = 'Password minimal 8 karakter.';
            } elseif ($password !== $konfirmasi) {
                $error = 'Konfirmasi password tidak sama.';
            } elseif ($this->user->emailTerdaftar($email)) {
                $error = 'Email sudah terdaftar.';
            }

            if ($error) {
                set_flash('error', $error);
                $this->redirect('index.php?page=auth&aksi=register');
            }

            $this->user->buat($nama, $email, $password);
            set_flash('sukses', 'Registrasi berhasil, silakan login.');
            $this->redirect('index.php?page=auth&aksi=login');
        }

        $this->view('auth/register', ['judul' => 'Register']);
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        session_start();
        set_flash('sukses', 'Anda sudah keluar.');
        $this->redirect('index.php?page=auth&aksi=login');
    }
}