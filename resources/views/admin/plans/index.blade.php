@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Plans</h4>
            <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Plan
            </a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Interval</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($plans as $plan)
                            <tr>
                                <td>{{ $plan->name }}</td>
                                <td>${{ number_format($plan->price, 2) }}</td>
                                <td>{{ ucfirst($plan->interval) }}</td>
                                <td>
                                    <span class="badge {{ $plan->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $plan->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <x-action-buttons
                                        :edit-route="'admin.plans.edit'"
                                        :delete-route="'admin.plans.destroy'"
                                        :model="$plan"
                                        delete-message="Are you sure you want to delete this plan?"
                                    />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No plans found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $plans->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
