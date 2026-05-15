<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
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
            <h3 class="mb-3 text-center">Verify OTP</h3>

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

            <form method="POST" action="{{ route('user.otp.verify') }}">
                @csrf
                <div class="mb-3">
                    <label for="otp" class="form-label">Enter OTP</label>
                    <input type="text" maxlength="6" pattern="\d{6}" class="form-control @error('otp') is-invalid @enderror" id="otp" name="otp" required>
                    @error('otp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Submit OTP</button>
                </div>
            </form>

            <div class="mt-3 text-center">
                <a href="{{ route('user.forgot.show') }}">Back</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
