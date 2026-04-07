<?php
require_once __DIR__ . "/../../core/model.php";

class User extends Model {
    
    // OTP berlaku selama 10 menit (600 detik)
    private $OTP_EXPIRATION_TIME = 120;
    
    // Password verifikasi kasir - UBAH INI KE PASSWORD YANG AMAN!
    private $KASIR_PASSWORD = "kasir123456"; // Ubah ke password yang lebih aman!

    public function register($data) {
        $otp = rand(100000, 999999);
        $password = md5($data['password']);
        $telp = isset($data['telp']) ? $data['telp'] : '';
        $role = isset($data['role']) ? $data['role'] : 'member';
        $now = date('Y-m-d H:i:s');

        // Validate role - hanya member dan kasir yang bisa register
        $allowed_roles = ['member', 'kasir'];
        if (!in_array($role, $allowed_roles)) {
            $role = 'member'; // Default ke member
        }

        // Jika register sebagai kasir, verifikasi password kasir
        if ($role === 'kasir') {
            $kasir_password = isset($data['kasir_password']) ? $data['kasir_password'] : '';
            if ($kasir_password !== $this->KASIR_PASSWORD) {
                return [
                    'status' => false,
                    'message' => '❌ Password verifikasi kasir salah! Registrasi sebagai kasir gagal.'
                ];
            }
        }

        $query = "INSERT INTO user (nama, username, password, role, telp, otp, otp_created_at, is_verified) 
        VALUES('$data[nama]', '$data[username]', '$password', '$role', '$telp', '$otp', '$now', 0)";
        
        if (!mysqli_query($this->db, $query)) {
            $error = mysqli_error($this->db);
            return [
                'status' => false,
                'message' => "❌ Register gagal: " . $error
            ];
        }

        return [
            'status' => true,
            'otp' => $otp,
            'role' => $role,
            'message' => '✓ Registrasi berhasil! OTP telah dikirim.'
        ];
    }

    public function verifyOtp($username, $otp) {
        // Cek apakah OTP sesuai
        $query = mysqli_query($this->db, "SELECT * FROM user WHERE username='$username' AND otp='$otp'");
        
        if (mysqli_num_rows($query) > 0) {
            $user = mysqli_fetch_assoc($query);
            
            // Cek apakah OTP masih berlaku
            $otp_created = strtotime($user['otp_created_at']);
            $now = time();
            $diff = $now - $otp_created;
            
            if ($diff > $this->OTP_EXPIRATION_TIME) {
                return ["status" => false, "message" => "OTP sudah expired (berlaku 10 menit)"];
            }
            
            // OTP valid, update is_verified
            mysqli_query($this->db, "UPDATE user SET is_verified=1, otp=NULL, otp_created_at=NULL WHERE username='$username'");
            return ["status" => true, "message" => "Verifikasi berhasil"];
        }
        
        return ["status" => false, "message" => "OTP tidak sesuai"];
    }

    public function getOtpRemainingTime($username) {
        $query = mysqli_query($this->db, "SELECT otp_created_at FROM user WHERE username='$username'");
        if (mysqli_num_rows($query) > 0) {
            $user = mysqli_fetch_assoc($query);
            if ($user['otp_created_at']) {
                $otp_created = strtotime($user['otp_created_at']);
                $now = time();
                $remaining = $this->OTP_EXPIRATION_TIME - ($now - $otp_created);
                
                if ($remaining > 0) {
                    return $remaining;
                }
            }
        }
        return 0;
    }

    public function login($username, $password) {
        $password = md5($password);
        $query = mysqli_query($this->db, 
            "SELECT * FROM user WHERE username='$username' AND password='$password' AND is_verified=1");
        return mysqli_fetch_assoc($query);
    }

    public function createKasir($data) {
        // Validasi input
        if (empty($data['nama']) || empty($data['username']) || empty($data['password'])) {
            return [
                'status' => false,
                'message' => 'Nama, username, dan password harus diisi!'
            ];
        }

        // Cek username sudah ada atau belum
        $check = mysqli_query($this->db, "SELECT * FROM user WHERE username='" . $data['username'] . "'");
        if (mysqli_num_rows($check) > 0) {
            return [
                'status' => false,
                'message' => 'Username sudah terdaftar! Gunakan username lain.'
            ];
        }

        $nama = $data['nama'];
        $username = $data['username'];
        $password = md5($data['password']);
        $telp = isset($data['telp']) ? $data['telp'] : '';
        $now = date('Y-m-d H:i:s');

        // Kasir langsung verified (tidak perlu OTP)
        $query = "INSERT INTO user (nama, username, password, role, telp, is_verified, created_at) 
        VALUES('$nama', '$username', '$password', 'kasir', '$telp', 1, '$now')";
        
        if (!mysqli_query($this->db, $query)) {
            return [
                'status' => false,
                'message' => 'Gagal membuat user kasir: ' . mysqli_error($this->db)
            ];
        }

        return [
            'status' => true,
            'message' => 'User kasir berhasil dibuat!'
        ];
    }
}
// Username: admin
//Password: admin123456