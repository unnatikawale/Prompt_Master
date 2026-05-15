@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row mx-0">
        <div class="col-12 px-0 px-md-3">
            <div class="card">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                    <h4 class="mb-3 mb-md-0">Edit Feature: {{ $feature->name }}</h4>
                    <a href="{{ route('admin.features.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Features
                    </a>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.features.update', $feature->id) }}" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-12 col-md-8 offset-md-2 col-lg-6 offset-lg-3">
                                <div class="form-group mb-4">
                                    <label for="name" class="form-label fw-bold">Feature Name <span class="text-danger">*</span></label>
                                    <input id="name" 
                                           type="text" 
                                           class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                           name="name" 
                                           value="{{ old('name', $feature->name) }}" 
                                           required 
                                           autocomplete="name" 
                                           autofocus
                                           placeholder="Enter feature name">

                                    @error('name')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        Enter a unique name for this feature
                                    </div>
                                </div>

                                <div class="d-grid d-md-flex justify-content-md-end gap-2 mt-4 pt-3 border-top">
                                    <a href="{{ route('admin.features.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-1"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="fas fa-save me-1"></i> Update Feature
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection