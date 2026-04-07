<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .otp-timer {
            font-size: 24px;
            font-weight: bold;
            color: #ff6b6b;
        }
        .otp-warning {
            color: #ff6b6b;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 col-md-4 mx-auto">
        <h3>Verifikasi OTP</h3>
        
        <?php if (isset($data['remaining']) && $data['remaining'] > 0): ?>
            <p class="text-muted mb-3">
                OTP berlaku untuk: 
                <span class="otp-timer" id="timer"><?php echo $data['remaining']; ?>s</span>
            </p>
        <?php else: ?>
            <p class="otp-warning">⏰ OTP sudah expired! Silakan register ulang.</p>
            <a href="index.php?page=register" class="btn btn-primary w-100">Register Ulang</a>
        <?php endif; ?>
        
        <form method="POST" action="index.php?page=doVerify">
            <input type="text" name="otp" class="form-control mb-2" placeholder="Masukkan 6 digit OTP" maxlength="6" required autofocus>
            <button type="submit" class="btn btn-primary w-100">Verifikasi</button>
        </form>
        <hr>
        <p class="text-center text-muted">Cek OTP di email Anda</p>
    </div>
</div>

<script>
    let timeRemaining = <?php echo isset($data['remaining']) ? $data['remaining'] : 0; ?>;
    const timerEl = document.getElementById('timer');
    
    if (timerEl) {
        const countdown = setInterval(() => {
            timeRemaining--;
            timerEl.textContent = timeRemaining + 's';
            
            if (timeRemaining <= 0) {
                clearInterval(countdown);
                setTimeout(() => {
                    window.location.href = 'index.php?page=register';
                }, 2000);
            }
        }, 1000);
    }
</script>

</body>
</html>