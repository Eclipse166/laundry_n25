<!DOCTYPE html>
<html>
<head>
    <title>OTP Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-backdrop {
            background: rgba(0,0,0,0.1) !important;
        }
        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 15px 15px 0 0;
        }
        .otp-display {
            font-size: 48px;
            font-weight: bold;
            letter-spacing: 10px;
            text-align: center;
            color: #667eea;
            font-family: 'Courier New', monospace;
            margin: 30px 0;
            padding: 20px;
            background: #f8f9ff;
            border-radius: 10px;
        }
        .otp-info {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
        }
        .redirect-info {
            text-align: center;
            font-size: 14px;
            color: #999;
            margin-top: 20px;
        }
        .copy-btn {
            margin-top: 10px;
        }
        .badge-warning-custom {
            background: #ff6b6b;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 16px;
        }
    </style>
</head>
<body>

<!-- Modal Pop-up -->
<div class="modal fade show" id="otpModal" tabindex="-1" style="display: block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">✓ Registrasi Berhasil</h5>
            </div>
            <div class="modal-body">
                <div class="otp-info">
                    <h6>Kode OTP Anda:</h6>
                <?php if (isset($data['role'])): ?>
                    <p class="text-muted mb-2">
                        Anda mendaftar sebagai: <strong><?= ucfirst($data['role']); ?></strong>
                    </p>
                <?php endif; ?>
                <div class="otp-display" id="otpCode">
                    <?php echo $data['otp'] ?? '000000'; ?>
                </div>
                
                <div class="alert alert-info" role="alert">
                    <strong>📌 Perhatian:</strong>
                    <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                        <li>Kode OTP berlaku hanya <strong>10 menit</strong></li>
                        <li>Jangan bagikan kode ini kepada siapapun</li>
                        <li>Copy kode di atas untuk verifikasi</li>
                    </ul>
                </div>
                
                <button class="btn btn-primary w-100 copy-btn" onclick="copyOTP()">
                    📋 Copy Kode OTP
                </button>
                
                <div class="redirect-info">
                    <p>Halaman akan otomatis pindah dalam <span id="countdown">5</span> detik...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Copy OTP ke clipboard
    function copyOTP() {
        const otpCode = document.getElementById('otpCode').textContent.trim();
        navigator.clipboard.writeText(otpCode).then(() => {
            alert('✓ Kode OTP sudah dicopy!');
        });
    }

    // Auto redirect countdown
    let countdown = 5;
    const countdownEl = document.getElementById('countdown');
    
    const interval = setInterval(() => {
        countdown--;
        countdownEl.textContent = countdown;
        
        if (countdown <= 0) {
            clearInterval(interval);
            window.location.href = 'index.php?page=verify';
        }
    }, 1000);
    
    // Optional: bisa close modal dengan klik tombol
    // document.querySelector('.modal-header .btn-close')?.addEventListener('click', () => {
    //     window.location.href = 'index.php?page=verify';
    // });
</script>

</body>
</html>
