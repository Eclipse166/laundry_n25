<?php
require_once __DIR__ . "/../model/user.php";

class AuthController extends Controller {

    public function login() {
        $this->view('login');
    }

    public function doLogin() {
        $userModel = new User();
        $user = $userModel->login($_POST['username'], $_POST['password']);

        if ($user) {
            $_SESSION['user'] = $user;
            header("Location: index.php?page=dashboard");
        } else {
            // Better error handling
            $conn = $GLOBALS['conn'] ?? null;
            if ($conn) {
                $username = $_POST['username'];
                $result = mysqli_query($conn, "SELECT id, username, role, is_verified FROM user WHERE username='$username'");
                if (mysqli_num_rows($result) > 0) {
                    $user_data = mysqli_fetch_assoc($result);
                    if ($user_data['is_verified'] == 0) {
                        echo "⚠️ Akun belum diverifikasi. Silakan verifikasi OTP terlebih dahulu.";
                    } else {
                        echo "❌ Username atau password salah!";
                    }
                } else {
                    echo "❌ Username tidak ditemukan! Pastikan sudah register atau hubungi admin.";
                }
            } else {
                echo "❌ Login gagal / belum verifikasi OTP";
            }
        }
    }

    public function register() {
        $this->view('register');
    }

    public function doRegister() {
        $userModel = new User();
        $result = $userModel->register($_POST);

        if (!$result['status']) {
            // Jika gagal
            echo "<div class='container mt-5'>";
            echo "<div class='alert alert-danger'>";
            echo $result['message'];
            echo "</div>";
            echo "<a href='?page=register' class='btn btn-primary'>Kembali ke Register</a>";
            echo "</div>";
            exit;
        }

        // Jika berhasil
        $_SESSION['username'] = $_POST['username'];
        $_SESSION['otp'] = $result['otp'];
        $_SESSION['role'] = $result['role'];

        // Tampilkan OTP dalam popup
        $this->view('otp_display', ['otp' => $result['otp'], 'role' => $result['role']]);
    }

    public function verify() {
        $username = $_SESSION['username'] ?? '';
        
        // Hitung sisa waktu OTP
        $userModel = new User();
        $remaining = $userModel->getOtpRemainingTime($username);
        
        $this->view('verif_otp', ['remaining' => $remaining]);
    }

    public function doVerify() {
        $userModel = new User();

        $result = $userModel->verifyOtp($_SESSION['username'], $_POST['otp']);
        
        if ($result['status']) {
            echo "✓ " . $result['message'];
            header("refresh:2;url=index.php?page=login");
        } else {
            echo "✗ " . $result['message'];
            header("refresh:3;url=index.php?page=verify");
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?page=login");
    }

    public function createKasir() {
        // Check if user is admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php?page=dashboard");
            exit;
        }

        $this->view('create_kasir');
    }

    public function doCreateKasir() {
        // Check if user is admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php?page=dashboard");
            exit;
        }

        $userModel = new User();
        $result = $userModel->createKasir($_POST);

        if ($result['status']) {
            header("Location: index.php?page=createKasir&success=1");
        } else {
            header("Location: index.php?page=createKasir&error=" . urlencode($result['message']));
        }
        exit;
    }
}