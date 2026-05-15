@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row mx-0">
        <div class="col-12 px-0 px-md-3">
            <div class="card">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center">
                    <h4 class="mb-3 mb-md-0">Levels</h4>
                    <a href="{{ route('admin.levels.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> <span class="d-none d-md-inline">Add New</span> Level
                    </a>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive" style="overflow-x: auto;">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-nowrap">Name</th>
                                    <th class="text-nowrap">Slug</th>
                                    <th class="text-nowrap">Created At</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($levels as $level)
                                    <tr>
                                        <td class="align-middle">{{ $level->name }}</td>
                                        <td class="align-middle small">{{ $level->slug }}</td>
                                        <td class="align-middle small">{{ $level->created_at->format('M d, Y') }}</td>
                                        <td class="text-end">
                                            <x-action-buttons
                                                :edit-route="'admin.levels.edit'"
                                                :delete-route="'admin.levels.destroy'"
                                                :model="$level"
                                                delete-message="Are you sure you want to delete this level?"
                                            />
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                                <span>No levels found</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center justify-content-md-between align-items-center flex-wrap gap-3 mt-4 px-3">
                        <div class="text-muted small d-none d-md-block">
                            Showing {{ $levels->firstItem() ?? 0 }} to {{ $levels->lastItem() ?? 0 }} of {{ $levels->total() }} entries
                        </div>
                        <div class="pagination-wrapper">
                            {{ $levels->onEachSide(1)->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
