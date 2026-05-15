@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">{{ __('Verify OTP') }}</div>

                <div class="card-body">
                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <p class="text-muted">
                        We've sent a 6-digit OTP to your registered email address. 
                        Please enter it below to verify your identity.
                    </p>

                    <form method="POST" action="{{ route('admin.password.verify') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="otp" class="form-label">
                                {{ __('Enter 6-digit OTP') }}
                            </label>
                            <input id="otp" 
                                   type="text" 
                                   class="form-control text-center @error('otp') is-invalid @enderror" 
                                   name="otp" 
                                   required 
                                   autofocus
                                   maxlength="6"
                                   pattern="\d{6}"
                                   inputmode="numeric"
                                   placeholder="------">

                            @error('otp')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Verify OTP') }}
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('admin.password.request') }}">Resend OTP</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-tab between OTP digits
    document.addEventListener('DOMContentLoaded', function() {
        const otpInput = document.getElementById('otp');
        
        otpInput.addEventListener('input', function(e) {
            // Remove any non-digit characters
            this.value = this.value.replace(/\D/g, '');
            
            // Limit to 6 digits
            if (this.value.length > 6) {
                this.value = this.value.slice(0, 6);
            }
        });
        
        // Focus the OTP input on page load
        otpInput.focus();
    });
</script>
@endpush
@endsection
