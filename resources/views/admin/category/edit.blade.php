@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Edit Category</h5>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name" class="form-label">Category Name</label>
                            <input id="name" type="text" 
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   name="name" 
                                   value="{{ old('name', $category->name) }}" 
                                   required 
                                   autofocus>

                            @error('name')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex flex-column flex-md-row gap-3 pt-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Update Category
                            </button>
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-lg">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 991.98px) {
        .container-fluid {
            padding-left: 280px !important;
        }
        .card {
            border: none;
            box-shadow: none;
        }
        .card-body {
            padding: 1rem 0 !important;
        }
    }
</style>
@endsection
