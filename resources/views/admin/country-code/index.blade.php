@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <h1 class="h5 mb-3 mb-md-0">Country Codes</h1>
                    <a href="{{ route('admin.country-codes.create') }}" class="btn btn-primary btn-sm">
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
                                  
                                    <th class="text-nowrap">Country</th>
                                    <th class="text-nowrap">Code</th>
                                    <th class="text-nowrap">ISO Code</th>
                                    <th class="text-nowrap">Created</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($countryCodes as $countryCode)
                                    <tr>
                                      
                                        <td class="align-middle">{{ $countryCode->name }}</td>
                                        <td class="align-middle">{{ $countryCode->formatted_code }}</td>
                                        <td class="align-middle">
                                            {{ strtoupper($countryCode->iso_code) }}
                                        </td>
                                        <td class="align-middle">
                                            <div class="text-nowrap">
                                                {{ $countryCode->created_at->format('M d, Y') }}
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <x-action-buttons
                                                :edit-route="'admin.country-codes.edit'"
                                                :delete-route="'admin.country-codes.destroy'"
                                                :model="$countryCode"
                                                delete-message="Are you sure you want to delete this country code?"
                                            />
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">No country codes found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center justify-content-md-between align-items-center flex-wrap gap-3 mt-4 px-3">
                        <div class="small text-muted d-none d-md-block">
                            Showing {{ $countryCodes->firstItem() }} to {{ $countryCodes->lastItem() }} of {{ $countryCodes->total() }} entries
                        </div>
                        <div class="pagination-wrapper">
                            {{ $countryCodes->withQueryString()->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection