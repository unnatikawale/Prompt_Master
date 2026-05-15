<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{
            --brand:#5b55ff; /* purple tone */
            --brand-dark:#4a44e6;
            --bg:#f3f4f8;
        }
        body{ background: var(--bg); }
        .auth-wrapper{
            max-width: 1100px;
            margin: 40px auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(41,72,152,0.15);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 680px;
        }
        .auth-left{
            padding: 40px 40px 0 40px;
            display: flex; 
            flex-direction: column;
        }
        .auth-header{ margin-bottom: 10px; }
        .auth-title{ font-weight: 700; font-size: 28px; margin: 0; }
        .auth-sub{ color:#6b7280; margin: 4px 0 24px; }
        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 0.2rem rgba(91, 85, 255, 0.25);
        }
        .btn-login {
            background-color: var(--brand);
            border: none;
            padding: 12px 0;
            font-weight: 600;
            width: 100%;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: var(--brand-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(91, 85, 255, 0.2);
        }
        .invalid-feedback {
            display: block;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #374151;
        }
        .input-group-text {
            background-color: #f9fafb;
            border: 1px solid #d1d5db;
            border-left: none;
            cursor: pointer;
        }
        .input-group .form-control:not(:first-child) {
            border-right: none;
        }
        .input-group .input-group-text {
            border-top-right-radius: 6px !important;
            border-bottom-right-radius: 6px !important;
        }
        .forgot-password {
            text-align: center;
            margin-top: 1rem;
        }
        .forgot-password a {
            color: var(--brand);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .forgot-password a:hover {
            color: var(--brand-dark);
            text-decoration: underline;
        }
        .signup-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #6b7280;
        }
        .signup-link a {
            color: var(--brand);
            font-weight: 500;
            text-decoration: none;
        }
        .signup-link a:hover {
            text-decoration: underline;
        }
        .auth-right{
            background: radial-gradient(1200px 600px at 20% -10%, rgba(255,255,255,0.15) 10%, transparent 60%),
                        linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%);
            color:#fff; display:flex; align-items:center; justify-content:center;
            position: relative;
            padding: 40px;
        }
        .card-illustration{
            width: 85%; max-width: 440px; background: rgba(255,255,255,0.12);
            border-radius: 20px; backdrop-filter: blur(2px); padding: 28px; box-shadow: inset 0 0 0 1px rgba(255,255,255,0.15);
        }
        .illus-hero{ width: 100%; aspect-ratio: 16 / 10; border-radius: 16px; background: rgba(255,255,255,0.18);
            overflow: hidden; display: block; }
        .illus-hero img{ width: 100%; height: 100%; object-fit: contain; display: block; }
        .banner-img{ width: 100%; height: auto; display: block; margin-top: 16px; border-radius: 16px; object-fit: contain; }
        .illus-title{ margin-top: 18px; font-weight: 700; font-size: 20px; }
        .illus-sub{ opacity: .9; }

        /* Responsive adjustments */
        @media (max-width: 992px) { /* tablets */
            .auth-wrapper{ grid-template-columns: 1fr; min-height: auto; }
            .auth-left{ padding: 28px 20px 0 20px; }
            .auth-right{ display: none; }
            .card-illustration{ width: 100%; }
        }

        @media (max-width: 576px) { /* phones */
            .auth-title{ font-size: 22px; }
            .auth-sub{ font-size: 14px; }
            .auth-right{ display: none; }
            .card-illustration{ padding: 16px; }
            .illus-hero{ aspect-ratio: 16 / 11; }
            .banner-img{ margin-top: 10px; border-radius: 12px; }
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <!-- Left: Form panel -->
    <div class="auth-left">
        <div class="auth-header">
            <h2 class="auth-title">Admin Login</h2>
            <div class="auth-sub">Please sign in to continue</div>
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

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" id="loginForm">
            @csrf
            <div class="mb-4">
                <label for="login" class="form-label">Email or Mobile Number <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('login') is-invalid @enderror"
                       id="login"
                       name="login"
                       value="{{ old('login') }}"
                       required
                       placeholder="Enter your email or mobile number">
                @error('login')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror"
                           id="password" 
                           name="password" 
                           required 
                           autocomplete="current-password"
                           placeholder="Enter your password">
                    <span class="input-group-text" id="toggle-password">
                        <i class="bi bi-eye-slash" id="password-icon"></i>
                    </span>
                </div>
                @error('password')
                    <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-login text-white">
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    Login
                </button>
                
                <div class="forgot-password">
                    <a href="{{ route('admin.password.request') }}">
                        {{ __('Forgot Your Password?') }}
                    </a>
                </div>
            </div>
        </form>

        <div class="signup-link">
            <p>Don't have an account? <a href="{{ route('admin.register.form') }}">Sign up here</a></p>
        </div>
    </div>

    <!-- Right: Illustration / marketing panel -->
    <div class="auth-right">
        <div class="card-illustration">
            <div class="illus-hero">
                <img class="banner-img" src="{{ asset('images/login.png') }}" alt="Login Image">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Form submission handling
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        const spinner = submitBtn.querySelector('.spinner-border');
        submitBtn.disabled = true;
        spinner.classList.remove('d-none');
    });

    // Toggle password visibility
    document.getElementById('toggle-password').addEventListener('click', function() {
        const password = document.getElementById('password');
        const icon = document.getElementById('password-icon');
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });
</script>
</body>
</html>
