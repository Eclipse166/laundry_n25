<!DOCTYPE html>
<html>
<head>
    <title>Buat User Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">🧺 Laundry N25 - Create Kasir</span>
        <a href="index.php?page=dashboard" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="card p-4 col-md-6 mx-auto">
        <h3 class="text-center mb-4">🔐 Buat User Kasir Baru</h3>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>✓ Berhasil!</strong> User kasir telah dibuat dan siap digunakan.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>✗ Gagal!</strong> <?= htmlspecialchars($_GET['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=doCreateKasir">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama kasir" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Username unik" required>
                <small class="text-muted">Username harus unik dan huruf kecil</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password kasir" required>
                <small class="text-muted">Minimal 6 karakter</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="telp" class="form-control" placeholder="08xxxxxxxxxx">
            </div>

            <div class="alert alert-info" role="alert">
                <strong>📌 Informasi:</strong>
                <ul class="mb-0" style="margin-top: 8px; padding-left: 20px;">
                    <li>User kasir akan langsung aktif (tidak perlu OTP)</li>
                    <li>Kasir bisa login dan input transaksi member</li>
                    <li>Hanya admin yang bisa membuat kasir baru</li>
                </ul>
            </div>

            <button type="submit" class="btn btn-primary w-100">Buat User Kasir</button>
        </form>

        <hr>

        <h5 class="mt-4">📋 Daftar Kasir yang Ada</h5>
        <?php
        $conn = $GLOBALS['conn'] ?? null;
        if ($conn) {
            $result = mysqli_query($conn, "SELECT id, nama, username, telp FROM user WHERE role='kasir' ORDER BY id DESC");
            if (mysqli_num_rows($result) > 0) {
                echo "<table class='table table-sm'>";
                echo "<thead><tr><th>Nama</th><th>Username</th><th>Telp</th></tr></thead><tbody>";
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['telp']) . "</td>";
                    echo "</tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<p class='text-muted'>Belum ada user kasir</p>";
            }
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
