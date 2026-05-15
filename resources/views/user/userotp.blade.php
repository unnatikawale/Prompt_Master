<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .otp-container {
            max-width: 450px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        .form-title {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .otp-inputs {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 20px;
        }
        .otp-input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            transition: border-color 0.3s;
        }
        .otp-input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            outline: none;
        }
        .btn-verify {
            background-color: #0d6efd;
            border: none;
            padding: 12px 0;
            font-weight: 600;
            width: 100%;
        }
        .btn-verify:hover {
            background-color: #0b5ed7;
        }
        .btn-resend {
            background-color: #6c757d;
            border: none;
            padding: 8px 16px;
            font-weight: 500;
        }
        .btn-resend:hover:not(:disabled) {
            background-color: #5a6268;
        }
        .timer {
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .email-display {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .invalid-feedback {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="otp-container">
            <h2 class="form-title">Verify Your Email</h2>
            
            <div class="email-display">
                <i class="bi bi-envelope-fill me-2"></i>
                We've sent an OTP to: <strong>{{ $email ?? session('signup_email') }}</strong>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('user.otp.verify') }}" id="otpForm">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label text-center d-block">Enter 6-digit OTP</label>
                    <div class="otp-inputs">
                        <input type="text" class="form-control otp-input" name="otp1" maxlength="1" required autofocus>
                        <input type="text" class="form-control otp-input" name="otp2" maxlength="1" required>
                        <input type="text" class="form-control otp-input" name="otp3" maxlength="1" required>
                        <input type="text" class="form-control otp-input" name="otp4" maxlength="1" required>
                        <input type="text" class="form-control otp-input" name="otp5" maxlength="1" required>
                        <input type="text" class="form-control otp-input" name="otp6" maxlength="1" required>
                    </div>
                    <input type="hidden" name="otp" id="otpHidden" required>
                </div>

                <div class="timer" id="timer">
                    Resend OTP in <span id="countdown">60</span> seconds
                </div>

                <div class="d-grid gap-2 mb-3">
                    <button type="submit" class="btn btn-primary btn-verify" id="verifyBtn">
                        <i class="bi bi-shield-check me-2"></i>Verify OTP
                    </button>
                </div>

                <div class="text-center">
                    <button type="button" class="btn btn-outline-secondary btn-resend" id="resendBtn" disabled>
                        <i class="bi bi-arrow-clockwise me-2"></i>Resend OTP
                    </button>
                </div>
            </form>

            <div class="text-center mt-3">
                <small class="text-muted">
                    <a href="{{ route('user.register.form') }}" class="text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i>Back to Signup
                    </a>
                </small>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // OTP Input handling
        const otpInputs = document.querySelectorAll('.otp-input');
        const otpHidden = document.getElementById('otpHidden');
        const timerElement = document.getElementById('timer');
        const countdownElement = document.getElementById('countdown');
        const resendBtn = document.getElementById('resendBtn');
        const verifyBtn = document.getElementById('verifyBtn');
        
        let timeLeft = 60;
        let timerInterval;

        // Auto-focus next input
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                if (e.target.value.length === 1) {
                    if (index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                    }
                }
                updateHiddenOtp();
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && e.target.value === '' && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });

            // Only allow numbers
            input.addEventListener('input', (e) => {
                e.target.value = e.target.value.replace(/[^0-9]/g, '');
            });
        });

        function updateHiddenOtp() {
            const otp = Array.from(otpInputs).map(input => input.value).join('');
            otpHidden.value = otp;
        }

        // Timer functionality
        function startTimer() {
            timeLeft = 60;
            updateTimerDisplay();
            resendBtn.disabled = true;
            
            timerInterval = setInterval(() => {
                timeLeft--;
                updateTimerDisplay();
                
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    timerElement.style.display = 'none';
                    resendBtn.disabled = false;
                }
            }, 1000);
        }

        function updateTimerDisplay() {
            countdownElement.textContent = timeLeft;
        }

        // Resend OTP functionality
        resendBtn.addEventListener('click', async () => {
            verifyBtn.disabled = true;
            verifyBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Sending...';
            
            try {
                const response = await fetch('{{ route('user.otp.resend') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        email: '{{ $email ?? session('signup_email') }}'
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Clear OTP inputs
                    otpInputs.forEach(input => input.value = '');
                    otpHidden.value = '';
                    otpInputs[0].focus();
                    
                    // Restart timer
                    timerElement.style.display = 'block';
                    startTimer();
                    
                    // Show success message
                    showAlert('success', data.message);
                } else {
                    showAlert('danger', data.message);
                }
            } catch (error) {
                showAlert('danger', 'Failed to resend OTP. Please try again.');
            } finally {
                verifyBtn.disabled = false;
                verifyBtn.innerHTML = '<i class="bi bi-shield-check me-2"></i>Verify OTP';
            }
        });

        function showAlert(type, message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            const container = document.querySelector('.otp-container');
            container.insertBefore(alertDiv, container.querySelector('form'));
            
            // Auto dismiss after 5 seconds
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }

        // Form submission
        document.getElementById('otpForm').addEventListener('submit', (e) => {
            if (otpHidden.value.length !== 6) {
                e.preventDefault();
                showAlert('danger', 'Please enter all 6 digits of the OTP');
                return false;
            }
        });

        // Start timer on page load
        startTimer();

        // Add CSRF token meta tag if not present
        if (!document.querySelector('meta[name="csrf-token"]')) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = document.querySelector('input[name="_token"]').value;
            document.head.appendChild(meta);
        }
    </script>
</body>
</html>
