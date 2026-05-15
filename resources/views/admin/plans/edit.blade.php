@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="card">
        <div class="card-header">
            <h4>Edit Plan: {{ $plan->name }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.plans.update', $plan->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="name" class="form-label">Plan Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $plan->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $plan->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $plan->price) }}" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="interval" class="form-label">Billing Interval <span class="text-danger">*</span></label>
                            <select class="form-select @error('interval') is-invalid @enderror" id="interval" name="interval" required>
                                <option value="month" {{ old('interval', $plan->interval) == 'month' ? 'selected' : '' }}>Monthly</option>
                                <option value="year" {{ old('interval', $plan->interval) == 'year' ? 'selected' : '' }}>Yearly</option>
                            </select>
                            @error('interval')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Features</label>
                    <div id="features-container">
                        @if(old('features', $plan->features))
                            @foreach(old('features', $plan->features) as $feature)
                                @if(!empty($feature))
                                <div class="input-group mb-2">
                                    <input type="text" name="features[]" class="form-control" value="{{ $feature }}" placeholder="Enter a feature">
                                    <button type="button" class="btn btn-outline-danger remove-feature">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                @endif
                            @endforeach
                        @endif
                        <div class="input-group mb-2">
                            <input type="text" name="features[]" class="form-control" placeholder="Enter a feature">
                            <button type="button" class="btn btn-outline-danger remove-feature">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" id="add-feature" class="btn btn-sm btn-secondary mt-2">
                        <i class="fas fa-plus"></i> Add Feature
                    </button>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $plan->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.plans.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Plan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add feature field
        document.getElementById('add-feature').addEventListener('click', function() {
            const container = document.getElementById('features-container');
            const newFeature = `
                <div class="input-group mb-2">
                    <input type="text" name="features[]" class="form-control" placeholder="Enter a feature">
                    <button type="button" class="btn btn-outline-danger remove-feature">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', newFeature);
        });

        // Remove feature field
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-feature') || e.target.closest('.remove-feature')) {
                const btn = e.target.classList.contains('remove-feature') ? e.target : e.target.closest('.remove-feature');
                btn.closest('.input-group').remove();
            }
        });
    });
</script>
@endpush
@endsection
