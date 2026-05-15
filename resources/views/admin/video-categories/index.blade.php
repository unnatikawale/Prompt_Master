@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row mx-0">
        <div class="col-12 px-0 px-md-3">
            <div class="card">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center">
                    <h4 class="mb-3 mb-md-0">Video Categories</h4>
                    <a href="{{ route('admin.video-categories.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> <span class="d-none d-md-inline">Add New</span> Category
                    </a>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive" style="overflow-x: auto; -webkit-overflow-scrolling: touch; font-size: 0.875rem;">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                   
                                    <th class="text-nowrap">Title</th>
                                    <th class="text-nowrap">Caption</th>
                                    <th class="text-nowrap">Created By</th>
                                    <th class="text-nowrap">Created At</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($videoCategories as $videoCategory)
                                    <tr>
                                        <td class="align-middle">{{ $videoCategory->title }}</td>
                                        <td class="align-middle small">{{ Str::limit($videoCategory->caption, 30) }}</td>
                                        <td class="align-middle small">{{ $videoCategory->creator->name ?? 'N/A' }}</td>
                                        <td class="align-middle small">{{ $videoCategory->created_at->format('M d, Y') }}</td>
                                        <td class="text-end">
                                            <x-action-buttons
                                                :edit-route="'admin.video-categories.edit'"
                                                :delete-route="'admin.video-categories.destroy'"
                                                :model="$videoCategory"
                                                delete-message="Are you sure you want to delete this video category?"
                                            />
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                                <span>No video categories found</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center justify-content-md-between align-items-center flex-wrap gap-3 mt-4 px-3">
                        <div class="text-muted small d-none d-md-block">
                            Showing {{ $videoCategories->firstItem() ?? 0 }} to {{ $videoCategories->lastItem() ?? 0 }} of {{ $videoCategories->total() }} entries
                        </div>
                        <div class="pagination-wrapper">
                            {{ $videoCategories->onEachSide(1)->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
