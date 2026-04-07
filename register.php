<!DOCTYPE html>
<html>
<head>
    <title>Register Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .role-info {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .admin-password-field {
            display: none;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 col-md-5 mx-auto">
        <h3 class="text-center">Pendaftaran Member & Kasir</h3>
        
        <!-- Tab Navigation -->
        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="member-tab" data-bs-toggle="tab" data-bs-target="#member" type="button" role="tab">👤 Member</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="kasir-tab" data-bs-toggle="tab" data-bs-target="#kasir" type="button" role="tab">💳 Kasir</button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Member Register Tab -->
            <div class="tab-pane fade show active" id="member" role="tabpanel">
                <form method="POST" action="index.php?page=doRegister">
                    <input type="hidden" name="role" value="member">
                    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
                    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                    <input type="text" name="telp" class="form-control mb-2" placeholder="No. Telepon (optional)">
                    
                    <div class="alert alert-info mb-3" role="alert">
                        <strong>📌 Member:</strong> Daftar sebagai pelanggan laundry
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">Daftar Sebagai Member</button>
                </form>
                <hr>
                <p class="text-center text-muted" style="font-size: 12px;">
                    Sebagai member, Anda bisa melihat riwayat transaksi dan program loyalitas
                </p>
            </div>

            <!-- Kasir Register Tab -->
            <div class="tab-pane fade" id="kasir" role="tabpanel">
                <form method="POST" action="index.php?page=doRegister">
                    <input type="hidden" name="role" value="kasir">
                    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
                    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                    <input type="text" name="telp" class="form-control mb-2" placeholder="No. Telepon (optional)">
                    
                    <label class="form-label">Password Verifikasi Kasir:</label>
                    <input type="password" name="kasir_password" class="form-control mb-3" placeholder="Masukkan password verifikasi kasir" required>
                    
                    <div class="alert alert-primary mb-3" role="alert">
                        <strong>💳 Kasir:</strong> Hanya yang memiliki password verifikasi kasir bisa mendaftar
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Daftar Sebagai Kasir</button>
                </form>
                <hr>
                <p class="text-center text-muted" style="font-size: 12px;">
                    Sebagai kasir, Anda bisa input transaksi dan kelola data member
                </p>
            </div>
        </div>

        <hr>
        <p class="text-center">Sudah punya akun? <a href="?page=login">Login di sini</a></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>