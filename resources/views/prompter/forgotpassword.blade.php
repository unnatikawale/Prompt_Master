<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prompter Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container-narrow { max-width: 520px; margin: 50px auto; }
        .card { border: none; box-shadow: 0 0 20px rgba(0,0,0,0.06); }
    </style>
</head>
<body>
<div class="container container-narrow">
    <div class="card">
        <div class="card-body p-4">
            <h3 class="mb-3 text-center">Forgot Password</h3>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (!session('otp_sent'))
                <form method="POST" action="{{ route('prompter.forgot.submit') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="identifier" class="form-label">Email or Mobile Number</label>
                        <input type="text" class="form-control @error('identifier') is-invalid @enderror" id="identifier" name="identifier" value="{{ old('identifier') }}" required>
                        @error('identifier')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Enter your registered email or 10-digit mobile number.</small>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Send OTP</button>
                    </div>
                </form>
            @else
                <div class="alert alert-info">Please enter the 6-digit OTP sent to your registered email.</div>
                <form method="POST" action="{{ route('prompter.forgot.verify') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="otp" class="form-label">Enter OTP</label>
                        <input type="text" maxlength="6" pattern="\d{6}" class="form-control @error('otp') is-invalid @enderror" id="otp" name="otp" required>
                        @error('otp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Verify OTP</button>
                    </div>
                </form>
            @endif

            <div class="mt-3 text-center">
                <a href="{{ route('login') }}">Back to Login</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
