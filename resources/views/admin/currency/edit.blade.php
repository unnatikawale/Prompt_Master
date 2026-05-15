@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0">Edit Currency: {{ $currency->name }}</h1>
                    <a href="{{ route('admin.currencies.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.currencies.update', $currency) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">Currency Name</label>
                            <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $currency->name) }}" 
                                   placeholder="Enter currency name" required autofocus>
                            
                            @error('name')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="code" class="form-label fw-semibold">Currency Code</label>
                            <input type="text" 
                                   class="form-control form-control-lg text-uppercase @error('code') is-invalid @enderror" 
                                   id="code" 
                                   name="code" 
                                   value="{{ old('code', $currency->code) }}" 
                                   placeholder="e.g., USD, EUR, GBP" 
                                   maxlength="3"
                                   required
                                   style="text-transform: uppercase;">
                            <div class="form-text">3-letter currency code (e.g., USD, EUR, GBP)</div>
                            
                            @error('code')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="symbol" class="form-label fw-semibold">Currency Symbol</label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('symbol') is-invalid @enderror" 
                                   id="symbol" 
                                   name="symbol" 
                                   value="{{ old('symbol', $currency->symbol) }}" 
                                   placeholder="e.g., $, €, £"
                                   maxlength="5">
                            <div class="form-text">Currency symbol (e.g., $, €, £, ¥)</div>
                            
                            @error('symbol')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="iso_code" class="form-label fw-semibold">ISO 4217 Code</label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('iso_code') is-invalid @enderror" 
                                   id="iso_code" 
                                   name="iso_code" 
                                   value="{{ old('iso_code', $currency->iso_code) }}" 
                                   maxlength="3" 
                                   placeholder="e.g., 840 (for USD), 978 (for EUR)"
                                   inputmode="numeric"
                                   pattern="[0-9]*">
                            <div class="form-text">3-digit numeric code (e.g., 840 for USD, 978 for EUR)</div>
                            
                            @error('iso_code')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-3 border-top">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> Update Currency
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-format code to uppercase
    document.getElementById('code').addEventListener('input', function(e) {
        this.value = this.value.toUpperCase();
    });
</script>
@endpush
@endsection
