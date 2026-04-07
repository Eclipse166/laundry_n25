<?php
// Gunakan global database connection (sudah di-setup di index.php)
$conn = $GLOBALS['conn'] ?? null;

if (!$conn) {
    die("Error: Koneksi database tidak tersedia");
}

if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO outlet (nama, alamat, telp) VALUES('$_POST[nama]', '$_POST[alamat]', '$_POST[telp]')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Outlet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Data Outlet</h3>

    <form method="POST" class="mb-3">
        <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Outlet">
        <input type="text" name="alamat" class="form-control mb-2" placeholder="Alamat">
        <input type="text" name="telp" class="form-control mb-2" placeholder="Telepon">
        <button name="tambah" class="btn btn-primary">Tambah</button>
    </form>

    <table class="table table-bordered">
        <tr>
            <th>No</th><th>Nama</th><th>Alamat</th><th>Telp</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM outlet");
        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['alamat'] ?></td>
            <td><?= $d['telp'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>