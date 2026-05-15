@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0">Edit Country Code: {{ $countryCode->name }}</h1>
                    <a href="{{ route('admin.country-codes.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.country-codes.update', $countryCode) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">Country Name</label>
                            <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $countryCode->name) }}" 
                                   placeholder="Enter country name" required autofocus>
                            
                            @error('name')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="code" class="form-label fw-semibold">Country Code</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">+</span>
                                <input type="text" 
                                       class="form-control @error('code') is-invalid @enderror" 
                                       id="code" 
                                       name="code" 
                                       value="{{ old('code', str_replace('+', '', $countryCode->code)) }}" 
                                       placeholder="e.g., 91" 
                                       required
                                       inputmode="numeric"
                                       pattern="[0-9]*">
                            </div>
                            <div class="form-text">Enter the country code without the + sign (e.g., 91 for +91)</div>
                            
                            @error('code')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="iso_code" class="form-label fw-semibold">ISO Code</label>
                            <input type="text" 
                                   class="form-control form-control-lg text-uppercase @error('iso_code') is-invalid @enderror" 
                                   id="iso_code" 
                                   name="iso_code" 
                                   value="{{ old('iso_code', $countryCode->iso_code) }}" 
                                   maxlength="3" 
                                   placeholder="e.g., IND"
                                   style="text-transform: uppercase;">
                            <div class="form-text">3-letter country code (e.g., IND, USA, GBR)</div>
                            
                            @error('iso_code')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-3 border-top">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> Update Country Code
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
    // Auto-format ISO code to uppercase
    document.getElementById('iso_code').addEventListener('input', function(e) {
        this.value = this.value.toUpperCase();
    });
</script>
@endpush
@endsection