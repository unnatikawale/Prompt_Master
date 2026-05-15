<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign Up - Prompter</title>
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
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(41,72,152,0.15);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            min-height: 680px;
            position: relative;
        }
        .auth-left{
            padding: 60px 60px 40px 60px;
            display: flex; 
            flex-direction: column;
            justify-content: center;
            height: 100%;
            overflow-y: auto;
        }
        .auth-header{ margin-bottom: 10px; }
        .auth-title{ font-weight: 700; font-size: 28px; margin: 0; }
        .auth-sub{ color:#6b7280; margin: 4px 0 16px; }
        
        .auth-right{
            background: radial-gradient(1200px 600px at 20% -10%, rgba(255,255,255,0.15) 10%, transparent 60%),
                        linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%);
            color:#fff; 
            display:flex; 
            align-items:center; 
            justify-content:center;
            position: relative;
            padding: 40px 60px;
            overflow: hidden;
            height: 100%;
        }
        .card-illustration{
            width: 100%;
            max-width: 100%;
            background: rgba(255,255,255,0.12);
            border-radius: 20px;
            backdrop-filter: blur(2px);
            padding: 40px;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.15);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .illus-hero { 
            width: 100%;
            height: 100%;
            border-radius: 16px;
            background: rgba(255,255,255,0.18);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .illus-hero img { 
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
            border-radius: 12px;
        }
        .banner-img{ width: 100%; height: auto; display: block; margin-top: 16px; border-radius: 16px; object-fit: contain; }
        .illus-title{ 
            margin-top: 18px; 
            font-weight: 700; 
            font-size: 24px; 
            margin-bottom: 12px;
            text-align: center;
        }
        .illus-sub{ 
            opacity: 0.9; 
            text-align: center;
            font-size: 16px;
            line-height: 1.5;
            margin: 0 auto;
            max-width: 90%;
        }
        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 0.2rem rgba(91, 85, 255, 0.25);
        }
        .btn-signup {
            background-color: var(--brand);
            border: none;
            padding: 12px 0;
            font-weight: 600;
            width: 100%;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-signup:hover {
            background-color: var(--brand-dark);
            transform: translateY(-2px);
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #6b7280;
        }
        .login-link a {
            color: var(--brand);
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 6px;
            color: #374151;
        }
        .form-control {
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .input-group-text {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-right: none;
            border-radius: 8px 0 0 8px;
        }
        .input-group .form-control:not(:first-child) {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }
        .invalid-feedback {
            display: block;
            margin-top: 4px;
            font-size: 0.85rem;
        }
        .text-muted {
            font-size: 0.85rem;
            margin-top: 4px;
            display: block;
        }
        .form-check-input:checked {
            background-color: var(--brand);
            border-color: var(--brand);
        }

        /* Responsive adjustments */
        @media (max-width: 1199.98px) { /* iPad and smaller */
            .auth-wrapper{ 
                grid-template-columns: 1fr; 
                min-height: 100vh;
                margin: 0;
                max-width: 100%;
                border-radius: 0;
            }
            .auth-left{ 
                padding: 40px 30px;
                justify-content: flex-start;
                height: auto;
                min-height: 100%;
            }
            .auth-right{ 
                display: none; /* Hide the image on iPad and smaller */
            }
        }

        @media (max-width: 767.98px) { /* phones */
            .auth-title{ 
                font-size: 22px; 
            }
            .auth-sub{ 
                font-size: 14px; 
            }
            .auth-wrapper {
                margin: 0;
                border-radius: 0;
            }
            .auth-left {
                padding: 30px 20px;
            }
            .btn-signup {
                padding: 12px 0;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <!-- Left: Form panel -->
    <div class="auth-left">
        <div class="auth-header">
            <h2 class="auth-title">Create Admin Account</h2>
            <div class="auth-sub">Fill in your details to get started</div>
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

            <form method="POST" action="{{ route('admin.register') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           id="name" name="name" value="{{ old('name') }}" required
                           autocomplete="name" autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           id="email" name="email" value="{{ old('email') }}" required
                           autocomplete="email">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="mobile_number" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">+91</span>
                        <input type="tel" class="form-control @error('mobile_number') is-invalid @enderror"
                               id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}"
                               pattern="[0-9]{10}" required inputmode="numeric" maxlength="10">
                    </div>
                    <small class="text-muted">Enter 10-digit mobile number</small>
                    @error('mobile_number')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                               id="password" name="password" required autocomplete="new-password"
                               minlength="8" maxlength="12"
                               pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,12}$"
                               title="Password must be 8-12 characters long, include at least one uppercase letter, one lowercase letter, one number, and one special character (@$!%*?&)">
                        <button class="btn btn-outline-secondary" type="button" id="toggle-password">
                            <i class="bi bi-eye-slash" id="password-icon"></i>
                        </button>
                    </div>
                    <small class="text-muted">
                        Password must be 8-12 characters long and include:<br>
                        • At least one uppercase letter<br>
                        • At least one lowercase letter<br>
                        • At least one number<br>
                        • At least one special character (@$!%*?&)
                    </small>
                    @error('password')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password-confirm" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password-confirm"
                               name="password_confirmation" required autocomplete="new-password">
                        <button class="btn btn-outline-secondary" type="button" id="toggle-confirm-password">
                            <i class="bi bi-eye-slash" id="confirm-password-icon"></i>
                        </button>
                    </div>
                    <div id="password-match" class="invalid-feedback">
                        Passwords do not match.
                    </div>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="is_admin" name="is_admin" value="yes">
                    <label class="form-check-label" for="is_admin">Register as Admin</label>
                </div>

                <button type="submit" class="btn btn-primary btn-signup">Sign Up</button>
            </form>

            <div class="login-link">
                <p>Already have an account? <a href="{{ route('admin.login') }}">Login here</a></p>
            </div>
        </div>

        <!-- Right: Illustration / marketing panel -->
        <div class="auth-right">
            <div class="card-illustration">
                <div class="illus-hero">
                    <img class="banner-img" src="{{ asset('images/login.png') }}" alt="Sign Up Image">
                </div>
                
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('password-confirm');
            const passwordMatch = document.getElementById('password-match');
            const mobileNumber = document.getElementById('mobile_number');
            const togglePassword = document.getElementById('toggle-password');
            const toggleConfirmPassword = document.getElementById('toggle-confirm-password');
            const passwordIcon = document.getElementById('password-icon');
            const confirmPasswordIcon = document.getElementById('confirm-password-icon');

            // Only digits for mobile number
            mobileNumber.addEventListener('input', () => {
                mobileNumber.value = mobileNumber.value.replace(/\D+/g, '');
            });

            // Validate mobile number format
            mobileNumber.addEventListener('input', function() {
                const mobilePattern = /^[0-9]{10}$/;
                mobileNumber.setCustomValidity(mobilePattern.test(mobileNumber.value) ? '' : 'Please enter a valid 10-digit mobile number');
            });

            // Toggle password visibility
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                passwordIcon.classList.toggle('bi-eye');
                passwordIcon.classList.toggle('bi-eye-slash');
            });

            // Toggle confirm password visibility
            toggleConfirmPassword.addEventListener('click', function() {
                const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPassword.setAttribute('type', type);
                confirmPasswordIcon.classList.toggle('bi-eye');
                confirmPasswordIcon.classList.toggle('bi-eye-slash');
            });

            // Check if passwords match
            function validatePassword() {
                if (password.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity("Passwords don't match");
                    passwordMatch.style.display = 'block';
                    confirmPassword.classList.add('is-invalid');
                    return false;
                } else {
                    confirmPassword.setCustomValidity('');
                    passwordMatch.style.display = 'none';
                    confirmPassword.classList.remove('is-invalid');
                    return true;
                }
            }
            password.addEventListener('input', validatePassword);
            confirmPassword.addEventListener('input', validatePassword);

            // Form submission
            const form = document.querySelector('form');
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity() || !validatePassword()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    </script>
</body>
</html>
