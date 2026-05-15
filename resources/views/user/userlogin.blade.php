<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - PromptMaster</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            position: relative;
            z-index: 10;
        }
        
        .auth-logo {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #5b55ff 0%, #3a36db 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-weight: 600;
        }
        
        .form-control {
            height: 45px;
            border-radius: 6px;
            padding: 10px 15px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #5b55ff;
            box-shadow: 0 0 0 0.2rem rgba(91, 85, 255, 0.25);
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
        }
        
        .btn-login {
            background-color: #5b55ff;
            border: none;
            padding: 12px 0;
            font-weight: 600;
            width: 100%;
            border-radius: 6px;
            color: white;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .btn-login:hover {
            background-color: #4a45e0;
            transform: translateY(-1px);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .signup-link {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
        }
        
        .signup-link a {
            color: #5b55ff;
            text-decoration: none;
            font-weight: 500;
        }
        
        .signup-link a:hover {
            text-decoration: underline;
        }
        
        .invalid-feedback {
            display: block;
            margin-top: 5px;
            color: #dc3545;
            font-size: 0.875em;
        }
        
        .input-group-text {
            cursor: pointer;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-left: none;
        }
        
        .input-group-text:focus {
            outline: none;
            box-shadow: none;
        }
        
        .form-check-input:checked {
            background-color: #5b55ff;
            border-color: #5b55ff;
        }
        
        .forgot-password {
            text-align: center;
            margin-top: 15px;
        }
        
        .forgot-password a {
            color: #6c757d;
            text-decoration: none;
            font-size: 0.9em;
        }
        
        .forgot-password a:hover {
            color: #5b55ff;
            text-decoration: underline;
        }
        
        /* Hide any other content that might be on the page */
        body {
    overflow: hidden;
}

    </style>
</head>
<body>
    <div class="login-container">
        <div class="auth-logo">PromptMaster</div>
        <h2 class="login-header">User Login</h2>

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

        <form id="loginForm" method="POST" action="{{ route('user.login.submit') }}">
            @csrf
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <div class="mb-4">
                <label for="login" class="form-label">Email or Mobile Number <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('login') is-invalid @enderror"
                       id="login"
                       name="login"
                       value="{{ old('login') }}"
                       required
                       autofocus
                       autocomplete="username"
                       placeholder="Enter your email or mobile number">
                @error('login')
                    <div class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </div>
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
                    <button class="btn btn-outline-secondary" type="button" id="toggle-password" tabindex="-1">
                        <i class="bi bi-eye-slash" id="password-icon"></i>
                    </button>
                    @error('password')
                        <div class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <div class="forgot-password">
                    <a href="{{ route('user.forgot.show') }}">Forgot password?</a>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-login" id="login-button">
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="spinner"></span>
                    <span id="button-text">Login</span>
                </button>
            </div>
        </form>

        <div class="signup-link">
            <p>Don't have an account? <a href="{{ route('user.register.form') }}">Sign up here</a></p>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Clean up any duplicate forms or containers
            const loginContainers = document.querySelectorAll('.login-container');
            if (loginContainers.length > 1) {
                // Keep only the first login container and remove others
                for (let i = 1; i < loginContainers.length; i++) {
                    loginContainers[i].parentNode.removeChild(loginContainers[i]);
                }
            }

            // Form submission handling
            document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = this;

    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.redirect) {
            if (window.self !== window.top) {
    // Redirect parent window (full page)
    window.top.location.href = data.redirect;
} else {
    // Normal redirect
    window.location.href = data.redirect;
}

        }
    })
    .catch(err => console.error(err));
});

            // Toggle password visibility
            const togglePassword = document.getElementById('toggle-password');
            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const password = document.getElementById('password');
                    const icon = document.getElementById('password-icon');
                    if (password && icon) {
                        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                        password.setAttribute('type', type);
                        icon.classList.toggle('bi-eye');
                        icon.classList.toggle('bi-eye-slash');
                        
                        // Focus back on password field after toggle
                        setTimeout(() => password.focus(), 0);
                    }
                });
            }

            // Auto-focus login field
            const loginField = document.getElementById('login');
            if (loginField) {
                // Small timeout to ensure the element is visible
                setTimeout(() => {
                    loginField.focus();
                    // Move cursor to end of input if there's a value
                    if (loginField.value) {
                        loginField.selectionStart = loginField.selectionEnd = loginField.value.length;
                    }
                }, 50);
            }

            // Handle Enter key to submit form
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.target.matches('button, a, [contenteditable]')) {
                    const activeElement = document.activeElement;
                    if (activeElement && activeElement.form) {
                        e.preventDefault();
                        activeElement.form.requestSubmit();
                    }
                }
            });
        });

    
    </script>
</body>
</html>
