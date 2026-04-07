<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">🧺 Laundry N25</span>
        <div>
            <?php 
            session_start();
            $user = $_SESSION['user'] ?? null;
            if ($user): ?>
                <span class="text-light me-3">
                    👤 <?= htmlspecialchars($user['nama']); ?> 
                    <span class="badge bg-info"><?= ucfirst($user['role']); ?></span>
                </span>
            <?php endif; ?>
            <a href="index.php?page=logout" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h2>Dashboard</h2>
            <p class="text-muted">Selamat datang di sistem manajemen Laundry N25</p>
        </div>
    </div>
</div>

<?php
// Gunakan global database connection (sudah di-setup di index.php)
$conn = $GLOBALS['conn'] ?? null;

if (!$conn) {
    echo "<div class='alert alert-danger'>Error: Koneksi database tidak tersedia</div>";
    exit;
}

if (!$user) {
    header("Location: index.php?page=login");
    exit;
}

$role = $user['role'];
$total_member = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM member"));
$total_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM user"));
$total_outlet = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM outlet"));
?>

<div class="container mt-4">
    <div class="row">
        <!-- Statistik -->
        <?php if ($role === 'admin'): ?>
            <!-- Admin melihat semua statistik -->
            <div class="col-md-4 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>👥 Total Member</h5>
                        <h2><?= $total_member ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>👨‍💼 Total User</h5>
                        <h2><?= $total_user ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5>🏪 Total Outlet</h5>
                        <h2><?= $total_outlet ?></h2>
                    </div>
                </div>
            </div>
        <?php elseif ($role === 'kasir'): ?>
            <!-- Kasir melihat statistik member dan outlet -->
            <div class="col-md-6 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>👥 Total Member</h5>
                        <h2><?= $total_member ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5>🏪 Outlet Anda</h5>
                        <h2><?= $total_outlet ?></h2>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Member melihat dashboard simplifikasi -->
            <div class="col-md-12 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>📋 Status Member Anda</h5>
                        <p class="mb-0">Anda terdaftar sebagai member Laundry N25</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Menu Navigasi berdasarkan Role -->
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h4 class="mb-3">Menu Utama</h4>
        </div>
    </div>

    <div class="row">
        <?php if ($role === 'admin'): ?>
            <!-- Menu Admin -->
            <div class="col-md-3 mb-3">
                <a href="index.php?page=createKasir" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>💳 Buat Kasir</h5>
                        <p class="text-muted">Buat user kasir baru</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="#" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>👨‍💼 Kelola User</h5>
                        <p class="text-muted">Manage pengguna sistem</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="#" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>🏪 Kelola Outlet</h5>
                        <p class="text-muted">Manage outlet laundry</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="#" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>📊 Laporan</h5>
                        <p class="text-muted">Lihat laporan sistem</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="#" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>⚙️ Pengaturan</h5>
                        <p class="text-muted">Sistem configuration</p>
                    </div>
                </a>
            </div>

        <?php elseif ($role === 'kasir'): ?>
            <!-- Menu Kasir -->
            <div class="col-md-3 mb-3">
                <a href="#" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>💳 Transaksi</h5>
                        <p class="text-muted">Input transaksi Member</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="#" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>👥 Data Member</h5>
                        <p class="text-muted">Lihat member Laundry</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="#" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>📋 Laporan Harian</h5>
                        <p class="text-muted">Laporan transaksi hari ini</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="#" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>⏰ Jadwal</h5>
                        <p class="text-muted">Jadwal kerja kasir</p>
                    </div>
                </a>
            </div>

        <?php else: ?>
            <!-- Menu Member -->
            <div class="col-md-4 mb-3">
                <a href="#" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>👤 Profil Saya</h5>
                        <p class="text-muted">Lihat data profil Anda</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="#" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>📜 Riwayat</h5>
                        <p class="text-muted">Riwayat transaksi</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="#" class="card text-center text-decoration-none text-dark">
                    <div class="card-body">
                        <h5>⭐ Promo</h5>
                        <p class="text-muted">Program loyalitas member</p>
                    </div>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>