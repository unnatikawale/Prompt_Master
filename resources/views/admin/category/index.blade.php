@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <h5 class="mb-3 mb-md-0">Categories</h5>
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add New
                    </a>
                </div>

                <div class="card-body p-0">
                    @if (session('success'))
                        <div class="alert alert-success m-4" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <div class="p-3 p-md-4">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            
                                            <th>Name</th>
                                            <th>Slug</th>
                                            <th>Created</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($categories as $category)
                                            <tr>
                                                
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="d-inline-block text-truncate" style="max-width: 200px;">{{ $category->name }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="text-muted small">{{ $category->slug }}</span>
                                                </td>
                                                <td>
                                                    <span class="text-muted small">{{ $category->created_at->format('M d, Y') }}</span>
                                                </td>
                                                <td class="text-end">
                                                    <x-action-buttons
                                                        :edit-route="'admin.categories.edit'"
                                                        :delete-route="'admin.categories.destroy'"
                                                        :model="$category"
                                                        delete-message="Are you sure you want to delete this category?"
                                                    />
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4">
                                                    <div class="text-muted">
                                                        <i class="fas fa-inbox fa-2x mb-3"></i>
                                                        <p class="mb-0">No categories found.</p>
                                                        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mt-3">
                                                            <i class="fas fa-plus me-2"></i>Create Your First Category
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    @if($categories->hasPages())
                        <div class="card-footer bg-white border-top-0 py-3">
                            <div class="d-flex justify-content-center">
                                {{ $categories->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

