@extends('layouts.admin')

@push('styles')
    <style>
        /* Base styles */
        @media (max-width: 991.98px) {
            .container-fluid {
                padding-left: 10px !important;
                padding-right: 10px !important;
            }
        }

        .dropdown-toggle::after {
            display: none !important;
        }

        .dropdown-toggle .dots {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            pointer-events: none;
        }

        .dropdown-toggle .dot {
            width: 3px;
            height: 3px;
            background-color: currentColor;
            border-radius: 50%;
            pointer-events: none;
        }

        .dropdown-menu {
            min-width: 12rem;
            border: 1px solid rgba(0, 0, 0, .15);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
            padding: 0.5rem 0;
            z-index: 1060;
            /* above common surfaces */
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
        }

        .dropdown-item i {
            width: 1.25em;
            text-align: center;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-item:active {
            background-color: #e9ecef;
        }

        .btn-outline-secondary {
            border-color: #dee2e6;
        }

        .btn-outline-secondary:hover {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }

        /* Custom styles for the dashboard */
        .main-data {
            width: 100%;
            margin: 0;
            padding-top: calc(var(--header-height) + 16px);
            /* clear space below topbar */
        }

        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin: 0 0 20px 0;
            width: 100%;
            max-width: 100%;
            overflow: visible;
            /* allow dropdowns to render outside card bounds */
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #eaeaea;
            padding: 15px 20px;
        }

        .table {
            margin: 0;
            padding: 0;
            width: 100% !important;
            border-collapse: collapse;
            table-layout: auto;
        }

        .table-responsive {
            width: 100%;
            margin: 0;
            padding: 0;
            overflow-x: auto;
            /* enable horizontal scroll when needed */
            overflow-y: visible;
            /* allow dropdowns to overflow vertically */
            -webkit-overflow-scrolling: touch;
            -ms-overflow-style: -ms-autohiding-scrollbar;
        }

        .table thead th {
            background-color: #f8f9fa;
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            padding: 12px 10px;
            border: none;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 10px;
            vertical-align: middle;
            border-color: #f0f0f0;
            color: #4a5568;
            font-size: 0.85rem;
            border-top: 1px solid #f0f0f0;
        }

        .table tbody tr {
            transition: all 0.2s;
        }

        .table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .badge {
            padding: 5px 8px;
            font-weight: 500;
            font-size: 0.7rem;
            border-radius: 4px;
            text-transform: capitalize;
            display: inline-flex;
            align-items: center;
            line-height: 1;
        }

        .badge-pending {
            background-color: #f6e05e;
            color: #744210;
        }

        .badge-approved {
            background-color: #c6f6d5;
            color: #22543d;
        }

        .badge-rejected {
            background-color: #fed7d7;
            color: #9b2c2c;
        }

        .card-body {
            padding: 0 !important;
            width: 100%;
            overflow: visible !important;
            /* prevent clipping dropdowns */
        }

        .btn-sm {
            padding: 0;
            font-size: 0.75rem;
            font-weight: 500;
            border-radius: 4px;
            min-width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-approve {
            background-color: #48bb78;
            border-color: #48bb78;
        }

        .btn-approve:hover {
            background-color: #38a169;
            border-color: #38a169;
        }

        .btn-reject {
            background-color: #e53e3e;
            border-color: #e53e3e;
        }

        .btn-reject:hover {
            background-color: #c53030;
            border-color: #c53030;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            align-items: center;
            justify-content: center;
            flex-wrap: nowrap;
            min-width: 100px;
        }

        .action-buttons form {
            display: inline-block;
            margin: 0 2px;
        }

        .filter-container {
            min-width: 180px;
        }

        .filter-container select {
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .content-header .container-fluid,
        .content .container-fluid {
            padding: 0 !important;
            margin: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
        }

        .card-body {
            padding: 0 !important;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }
    </style>
@endpush

@section('content')
<div class="main-data admin-content">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-sm-6">
                    <h1 class="m-0 text-gray-800">Prompter Management</h1>
                    <p class="text-muted mb-0">Manage all prompter applications and their status</p>
                </div>
                <div class="col-sm-6 d-flex justify-content-end">
                    <div class="filter-container">
                        <select id="statusFilter" class="form-control form-control-sm" onchange="filterPrompters()">
                            <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>All Records</option>
                            <option value="approved" {{ $filter === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $filter === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="pending" {{ $filter === 'pending' ? 'selected' : '' }}>Pending Review</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive w-100">
                        <table class="table table-hover align-middle w-100">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th style="width: 35%;">Email</th>
                                    <th style="width: 15%;">Mobile</th>
                                    <th style="width: 15%;">Status</th>
                                    <th style="width: 10%;" class="text-center">View</th>
                                    <th style="width: 10%;" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                @php $counter = 1; @endphp
                                @forelse($prompters as $prompter)
                                    <tr>
                                        <td class="text-sm text-secondary">{{ $counter++ }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ms-2">
                                                    <p class="text-xs font-weight-bold mb-0">{{ $prompter->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-sm text-secondary">{{ $prompter->mobile_number ?? 'N/A' }}</td>
                                        <td>
                                            @if($prompter->criteria === 'approved')
                                                <span class="badge badge-approved">
                                                    <i class="fas fa-check-circle me-1"></i> Approved
                                                </span>
                                            @elseif($prompter->criteria === 'rejected')
                                                <span class="badge badge-rejected">
                                                    <i class="fas fa-times-circle me-1"></i> Rejected
                                                </span>
                                            @else
                                                <span class="badge badge-pending">
                                                    <i class="fas fa-clock me-1"></i> Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-primary px-3 py-2"
                                                style="min-width: 100px;"
                                                onclick="viewDetails('{{ $prompter->id }}', '{{ addslashes($prompter->name) }}', '{{ $prompter->email }}', '{{ $prompter->mobile_number }}', '{{ $prompter->criteria }}', '{{ $prompter->created_at->format('M d, Y') }}', '{{ addslashes($prompter->prompt_experience) }}', '{{ addslashes($prompter->prompt_content) }}', '{{ addslashes($prompter->bank_name) }}', '{{ $prompter->bank_code_ifsc }}', '{{ addslashes($prompter->recipient_name) }}', '{{ $prompter->account_number }}', '{{ $prompter->upi_id }}')">
                                                <i class="fas fa-eye me-2"></i>View
                                            </button>
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button
                                                    class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center justify-content-center"
                                                    type="button" id="dropdownMenuButton{{ $prompter->id }}"
                                                    data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}'
                                                    aria-expanded="false" style="width: 32px; height: 32px; padding: 0;">
                                                    <span class="dots">
                                                        <span class="dot"></span>
                                                        <span class="dot"></span>
                                                        <span class="dot"></span>
                                                    </span>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end"
                                                    aria-labelledby="dropdownMenuButton{{ $prompter->id }}">
                                                    @if($prompter->criteria !== 'approved')
                                                        <li>
                                                            <form action="{{ route('admin.prompter.approve', $prompter->id) }}"
                                                                method="POST" class="d-inline w-100">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item text-success">
                                                                    <i class="fas fa-check me-2"></i>Approve
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                    @if($prompter->criteria !== 'rejected')
                                                        <li>
                                                            <form action="{{ route('admin.prompter.reject', $prompter->id) }}"
                                                                method="POST" class="d-inline w-100">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item text-danger"
                                                                    onclick="return confirm('Are you sure you want to reject this prompter?')">
                                                                    <i class="fas fa-times me-2"></i>Reject
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                                <p class="mb-0">No prompters found</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Prompter Details Modal -->
<div class="modal fade" id="prompterDetailsModal" tabindex="-1" aria-labelledby="prompterDetailsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border: none; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header border-0 pb-0" style="padding: 1.5rem 2rem 0;">
                <h5 class="modal-title fw-bold fs-4" id="prompterDetailsModalLabel">Prompter Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                <!-- Personal Information Section -->
                <div class="mb-4 pb-4 border-bottom">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                            <i class="fas fa-user text-primary"></i>
                        </div>
                        <h6 class="fw-bold text-uppercase text-primary mb-0">Personal Information</h6>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted small mb-1 d-block">Name</label>
                                <p class="mb-0 fw-medium text-dark" id="detail-name">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted small mb-1">Email</label>
                                <p class="mb-0" id="detail-email">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted small mb-1">Mobile Number</label>
                                <p class="mb-0" id="detail-mobile">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted small mb-1">Status</label>
                                <div id="detail-status" class="badge">-</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted small mb-1">Registration Date</label>
                                <p class="mb-0" id="detail-created-at">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Work Information Section -->
                <div class="mb-4 pb-4 border-bottom">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-warning bg-opacity-10 p-2 rounded me-3">
                            <i class="fas fa-briefcase text-warning"></i>
                        </div>
                        <h6 class="fw-bold text-uppercase text-warning mb-0">Work Information</h6>
                    </div>
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-muted small mb-1 d-block">Prompt Experience</label>
                                <p class="mb-0 text-dark" id="detail-experience">-</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="text-muted small mb-1">Prompt Content</label>
                                <p class="mb-0" id="detail-content">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bank Information Section -->
                <div class="mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                            <i class="fas fa-university text-success"></i>
                        </div>
                        <h6 class="fw-bold text-uppercase text-success mb-0">Bank Details</h6>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted small mb-1 d-block">Bank Name</label>
                                <p class="mb-0 text-dark" id="detail-bank-name">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted small mb-1">Account Number</label>
                                <p class="mb-0" id="detail-account-number">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted small mb-1">Recipient Name</label>
                                <p class="mb-0" id="detail-recipient-name">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted small mb-1">IFSC Code</label>
                                <p class="mb-0" id="detail-ifsc">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted small mb-1">UPI ID</label>
                                <p class="mb-0" id="detail-upi">-</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        function filterPrompters() {
            const filter = document.getElementById('statusFilter').value;
            window.location.href = '{{ route("admin.dashboard") }}?filter=' + filter;
        }

        function viewDetails(id, name, email, mobile, status, createdAt, experience, content, bankName, ifsc, recipientName, accountNumber, upi) {
            // Set the modal title with prompter name
            document.getElementById('prompterDetailsModalLabel').textContent = name || 'Prompter Details';

            // Helper function to format text (replace null/undefined with '-', otherwise return the value)
            const formatText = (text) => text && text !== 'null' && text !== 'undefined' ? text : '-';

            // Set personal information
            document.getElementById('detail-name').textContent = formatText(name);
            document.getElementById('detail-email').textContent = formatText(email);
            document.getElementById('detail-mobile').textContent = formatText(mobile);

            // Set status with appropriate badge color
            const statusText = status || 'Pending';
            const statusBadge = document.getElementById('detail-status');
            statusBadge.textContent = statusText.charAt(0).toUpperCase() + statusText.slice(1);
            statusBadge.className = 'badge ' + (status === 'approved' ? 'bg-success' : status === 'rejected' ? 'bg-danger' : 'bg-warning');

            document.getElementById('detail-created-at').textContent = formatText(createdAt);

            // Set work information
            document.getElementById('detail-experience').textContent = formatText(experience);
            document.getElementById('detail-content').textContent = formatText(content);

            // Set bank information
            document.getElementById('detail-bank-name').textContent = formatText(bankName);
            document.getElementById('detail-ifsc').textContent = formatText(ifsc);
            document.getElementById('detail-recipient-name').textContent = formatText(recipientName);
            document.getElementById('detail-account-number').textContent = accountNumber && accountNumber !== 'null' ? '••••' + accountNumber.slice(-4) : '-';
            document.getElementById('detail-upi').textContent = formatText(upi);

            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('prompterDetailsModal'));
            modal.show();
        }
    </script>
@endpush