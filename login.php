<!DOCTYPE html>
<html>
<head>
    <title>Login Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 col-md-4 mx-auto">
        <h3 class="text-center">Login</h3>
        <form method="POST" action="index.php?page=doLogin">
            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <hr>
        <p class="text-center">Belum punya akun? <a href="?page=register">Daftar di sini</a></p>
    </div>
</div>

</body>
</html>