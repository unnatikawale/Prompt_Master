@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <h1 class="h5 mb-3 mb-md-0">Locations</h1>
                    <a href="{{ route('admin.locations.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Add New
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-sm small">
                                <thead class="table-light">
                                    <tr>
                                       
                                        <th class="text-nowrap">Name</th>
                                        <th class="text-nowrap">Slug</th>
                                        <th class="text-nowrap">Created</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($locations as $location)
                                        <tr>
                                            
                                            <td class="align-middle">{{ $location->name }}</td>
                                            <td class="align-middle">
                                                <div class="text-truncate" style="max-width: 100px;">
                                                    {{ $location->slug }}
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span class="d-none d-sm-inline">{{ $location->created_at->format('M d, Y') }}</span>
                                                <span class="d-inline d-sm-none">{{ $location->created_at->format('m/d/y') }}</span>
                                            </td>
                                        <td class="text-end">
                                            <x-action-buttons
                                                :edit-route="'admin.locations.edit'"
                                                :delete-route="'admin.locations.destroy'"
                                                :model="$location"
                                                delete-message="Are you sure you want to delete this location?"
                                            />
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">No locations found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-center mt-4 px-3 gap-3">
                        <div class="small text-muted">
                            Showing {{ $locations->firstItem() }} to {{ $locations->lastItem() }} of {{ $locations->total() }} entries
                        </div>
                        <div class="pagination-wrapper">
                            {{ $locations->withQueryString()->onEachSide(1)->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection