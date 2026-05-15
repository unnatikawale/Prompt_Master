<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prompter Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 420px; margin: 60px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.08); }
        .signup-link {
            text-align: center;
            margin-top: 20px;
        }
        .invalid-feedback {
            display: block;
        }
        .btn-login {
            background-color: rgb(91, 85, 255);
            border: none;
            padding: 10px 0;
            font-weight: 600;
            width: 100%;
        }
        .btn-login:hover {
            background-color:rgba(91, 85, 255, 0.79);
        }
    </style>
    </head>
<body>
    <div class="container">
        <div class="login-container">
            <h3 class="text-center mb-4">Prompter Login</h3>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->has('login'))
                <div class="alert alert-danger">{{ $errors->first('login') }}</div>
            @endif

            <form method="POST" action="{{ route('prompter.login') }}" target="_top" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="identifier" class="form-label">Email or Mobile Number</label>
                    <input type="text" class="form-control @error('identifier') is-invalid @enderror" id="identifier" name="identifier" value="{{ old('identifier') }}" required>
                    @error('identifier')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password">
                        <button class="btn btn-outline-secondary" type="button" id="toggle-password">
                            <i class="bi bi-eye-slash" id="password-icon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-login">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        Login
                    </button>
                </div>
                <div class="mt-3 text-center">
                    <a href="{{ route('prompter.forgot.show') }}" target="_top">Forgot password?</a>
                </div>
            </form>
            <div class="signup-link">
                <p>Don't have an account? <a href="{{ route('prompter.register.form') }}">Sign up here</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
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

