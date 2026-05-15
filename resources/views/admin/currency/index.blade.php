@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <h1 class="h5 mb-3 mb-md-0">Currencies</h1>
                    <a href="{{ route('admin.currencies.create') }}" class="btn btn-primary btn-sm">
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
                        <table class="table table-striped table-hover table-sm small">
                            <thead class="table-light">
                                <tr>
                                   
                                    <th class="text-nowrap">Currency Name</th>
                                    <th class="text-nowrap">Code</th>
                                    <th class="text-nowrap">Symbol</th>
                                    <th class="text-nowrap">ISO Code</th>
                                    <th class="text-nowrap">Created</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($currencies as $currency)
                                    <tr>
                                      
                                        <td class="align-middle">{{ $currency->name }}</td>
                                        <td class="align-middle">{{ $currency->code }}</td>
                                        <td class="align-middle">{{ $currency->symbol }}</td>
                                        <td class="align-middle">
                                            {{ strtoupper($currency->iso_code) }}
                                        </td>
                                        <td class="align-middle">
                                            <div class="text-nowrap">
                                                {{ $currency->created_at->format('M d, Y') }}
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex gap-2 justify-content-end">
                                                <a href="{{ route('admin.currencies.edit', $currency) }}" 
                                                   class="btn btn-outline-primary btn-sm" 
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                    <span class="d-none d-sm-inline ms-1">Edit</span>
                                                </a>
                                                <form action="{{ route('admin.currencies.destroy', $currency) }}" 
                                                      method="POST" 
                                                      onsubmit="return confirm('Are you sure you want to delete this currency?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                            title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                        <span class="d-none d-sm-inline ms-1">Delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">No currencies found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center justify-content-md-between align-items-center flex-wrap gap-3 mt-4 px-3">
                        <div class="small text-muted d-none d-md-block">
                            Showing {{ $currencies->firstItem() }} to {{ $currencies->lastItem() }} of {{ $currencies->total() }} entries
                        </div>
                        <div class="pagination-wrapper">
                            {{ $currencies->withQueryString()->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
