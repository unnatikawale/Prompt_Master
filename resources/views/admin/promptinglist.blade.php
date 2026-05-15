@extends('layouts.admin')

@section('content')
    <div class="container-fluid admin-content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Applied Prompts</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="appliedPromptsTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Input Text</th>
                                        <th>Process</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>View</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($appliedPrompts as $index => $prompt)
                                        <tr>
                                            <td>{{ $appliedPrompts->firstItem() + $index }}</td>
                                            <td>{!! \Illuminate\Support\Str::limit(strip_tags($prompt->input_text), 50) !!}</td>
                                            <td>{!! $prompt->process ? \Illuminate\Support\Str::limit(strip_tags($prompt->process), 30) : 'N/A' !!}
                                            </td>
                                            <td>{{ $prompt->category ?? 'N/A' }}</td>
                                            <td>${{ number_format($prompt->price, 2) }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $prompt->status === 'approved' ? 'success' : ($prompt->status === 'rejected' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($prompt->status ?? 'pending') }}
                                                </span>
                                            </td>
                                            <td>
                                                <button
                                                    class="btn btn-sm btn-outline-primary view-prompt d-flex align-items-center"
                                                    data-bs-toggle="modal" data-bs-target="#viewPromptModal"
                                                    data-input="{!! htmlspecialchars($prompt->input_text) !!}"
                                                    data-output="{{ $prompt->output_text }}"
                                                    data-process="{!! htmlspecialchars($prompt->process) !!}"
                                                    data-category="{{ $prompt->category }}"
                                                    data-pricing-type="{{ $prompt->pricing_type }}"
                                                    data-price="{{ $prompt->price }}" data-images='@json($prompt->images)'>
                                                    <i class="fas fa-eye me-1"></i> View
                                                </button>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button
                                                        class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center justify-content-center"
                                                        type="button" id="dropdownMenuButton{{ $prompt->id }}"
                                                        data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}'
                                                        aria-expanded="false" style="width: 32px; height: 32px; padding: 0;">
                                                        <span class="dots">
                                                            <span class="dot"></span>
                                                            <span class="dot"></span>
                                                            <span class="dot"></span>
                                                        </span>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end"
                                                        aria-labelledby="dropdownMenuButton{{ $prompt->id }}">
                                                        @if($prompt->status !== 'approved')
                                                            <li>
                                                                <button type="button"
                                                                    class="dropdown-item text-success approve-prompt"
                                                                    data-id="{{ $prompt->id }}">
                                                                    <i class="fas fa-check me-2"></i> Approve
                                                                </button>
                                                            </li>
                                                        @endif
                                                        @if($prompt->status !== 'rejected')
                                                            <li>
                                                                <form action="{{ route('admin.prompt.reject', $prompt->id) }}"
                                                                    method="POST" class="d-inline">
                                                                    @csrf
                                                                    <button type="submit" class="dropdown-item text-danger">
                                                                        <i class="fas fa-times me-2"></i> Reject
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center mt-3">
                                {{ $appliedPrompts->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="statusToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toastMessage">
                Action completed successfully
            </div>
        </div>
    </div>

    <!-- View Prompt Modal -->
    <div class="modal fade" id="viewPromptModal" tabindex="-1" aria-labelledby="viewPromptModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewPromptModalLabel">Prompt Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <h6>Input Text</h6>
                        <div class="border p-3 rounded" id="modalInputText"></div>
                    </div>
                    <div class="mb-3">
                        <h6>Output Text</h6>
                        <div class="border p-3 rounded" id="modalOutputText"></div>
                    </div>
                    <div class="mb-3">
                        <h6>Process</h6>
                        <div class="border p-3 rounded" id="modalProcess"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Category</h6>
                            <p id="modalCategory"></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Pricing Type</h6>
                            <p id="modalPricingType"></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Price</h6>
                            <p id="modalPrice"></p>
                        </div>
                    </div>
                    <div class="mb-3" id="imagesContainer">
                        <h6>Images</h6>
                        <div class="row" id="promptImages">
                            <!-- Images will be inserted here by JavaScript -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Level Selection Modal -->
    <div class="modal fade" id="levelSelectionModal" tabindex="-1" aria-labelledby="levelSelectionModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="levelSelectionModalLabel">Select Prompt Level</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="approvePromptForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="_method" value="POST">
                    <input type="hidden" name="prompt_id" id="promptId">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="promptLevel" class="form-label">Select Level</label>
                            <select class="form-select" id="promptLevel" name="level" required>
                                <option value="">-- Select Level --</option>
                                @foreach($levels as $level)
                                    <option value="{{ $level->name }}">{{ ucfirst($level->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save & Approve</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize toast notifications
            const toastEl = document.getElementById('statusToast');
            let toast = null;
            if (toastEl) {
                toast = new bootstrap.Toast(toastEl, {
                    autohide: true,
                    delay: 3000
                });
            }

            // Function to update the status badge
            function updateStatusBadge(row, status) {
                const badge = row.querySelector('td:nth-child(5) .badge');
                if (!badge) return;

                // Update badge class and text
                badge.className = 'badge bg-' + (status === 'approved' ? 'success' : (status === 'rejected' ? 'danger' : 'warning')) + ' status-badge';
                badge.textContent = status.charAt(0).toUpperCase() + status.slice(1);

                // Update the status in the data attribute
                const viewButton = row.querySelector('.view-prompt');
                if (viewButton) {
                    viewButton.setAttribute('data-status', status);
                }
            }

            // Function to handle form submission
            async function handleFormSubmit(form, event) {
                event.preventDefault();

                const formData = new FormData(form);
                const url = form.action;

                // Find the related table row by prompt id since the form is inside a modal
                let promptIdForRow = formData.get('prompt_id') || document.getElementById('promptId')?.value;
                let rowButton = null;
                if (promptIdForRow) {
                    rowButton = document.querySelector(`.approve-prompt[data-id="${promptIdForRow}"]`);
                }
                const row = rowButton ? rowButton.closest('tr') : null;

                try {
                    // Resolve CSRF token safely (from form first, then <meta>)
                    let csrfToken = form.querySelector('input[name="_token"]')?.value ||
                        document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    });

                    let data;
                    const contentType = response.headers.get('content-type') || '';
                    if (contentType.includes('application/json')) {
                        data = await response.json();
                    } else {
                        // Fallback to text and wrap into a message
                        const text = await response.text();
                        data = { message: text };
                    }

                    if (response.ok) {
                        // Update the status in the UI
                        const status = url.includes('approve') ? 'approved' : 'rejected';
                        if (row) {
                            updateStatusBadge(row, status);
                        }

                        // Hide the action that was just taken
                        const actionsUl = rowButton ? rowButton.closest('ul') : null;
                        if (actionsUl) {
                            const actionItems = actionsUl.querySelectorAll('li');
                            actionItems.forEach(item => {
                                if (rowButton && item.contains(rowButton)) {
                                    item.style.display = 'none';
                                }
                            });
                        }

                        // Show success message
                        const toastMessage = document.getElementById('toastMessage');
                        if (toastMessage) {
                            toastMessage.textContent = data.message || 'Action completed successfully';
                            if (toast) {
                                toast.show();
                            } else {
                                // Fallback to alert if toast is not available
                                alert(data.message || 'Action completed successfully');
                            }
                        }

                        // Hide the modal if this was an approval
                        if (status === 'approved') {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('levelSelectionModal'));
                            if (modal) modal.hide();
                            // Reload to ensure lists reflect latest data across pages
                            setTimeout(() => window.location.reload(), 400);
                        }
                    } else {
                        throw new Error(data.message || 'An error occurred');
                    }
                } catch (error) {
                    alert('Error: ' + error.message);
                }
            }

            // Handle view prompt modal
            const viewPromptModal = document.getElementById('viewPromptModal');
            if (viewPromptModal) {
                viewPromptModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;

                    // Get the data attributes
                    const inputText = button.getAttribute('data-input');
                    const outputText = button.getAttribute('data-output');
                    const category = button.getAttribute('data-category') || 'N/A';
                    const pricingType = button.getAttribute('data-pricing-type');
                    const price = button.getAttribute('data-price');
                    const process = button.getAttribute('data-process');
                    const images = JSON.parse(button.getAttribute('data-images') || '[]');

                    // Update the modal content
                    document.getElementById('modalInputText').innerHTML = inputText;
                    document.getElementById('modalOutputText').innerHTML = outputText || 'No output provided';
                    document.getElementById('modalProcess').innerHTML = process || 'No process provided';
                    document.getElementById('modalCategory').textContent = category;
                    document.getElementById('modalPricingType').textContent = pricingType ? pricingType.charAt(0).toUpperCase() + pricingType.slice(1) : 'N/A';
                    document.getElementById('modalPrice').textContent = price ? '$' + parseFloat(price).toFixed(2) : 'N/A';

                    // Update images
                    const imagesContainer = document.getElementById('promptImages');
                    imagesContainer.innerHTML = ''; // Clear previous images

                    if (images && images.length > 0) {
                        images.forEach(image => {
                            if (!image) return; // Skip if image is null or undefined

                            const col = document.createElement('div');
                            col.className = 'col-6 col-md-4 col-lg-3 mb-3';

                            // Create image element with error handling
                            const img = document.createElement('img');
                            img.src = image;
                            img.className = 'img-fluid w-100';
                            img.style.height = '200px';
                            img.style.objectFit = 'contain';
                            img.alt = 'Prompt Image';
                            img.onerror = function () {
                                // If image fails to load, show a placeholder
                                this.onerror = null; // Prevent infinite loop
                                this.src = 'https://via.placeholder.com/300x200?text=Image+Not+Found';
                                this.style.objectFit = 'cover';
                            };

                            // Create card with image
                            const card = document.createElement('div');
                            card.className = 'card h-100';
                            card.appendChild(img);

                            col.appendChild(card);
                            imagesContainer.appendChild(col);
                        });
                        document.getElementById('imagesContainer').style.display = 'block';
                    } else {
                        document.getElementById('imagesContainer').style.display = 'none';
                    }
                });
            }

            // Handle approve button click with better error handling
            document.addEventListener('click', function (e) {
                if (e.target.closest('.approve-prompt')) {
                    e.preventDefault();
                    const button = e.target.closest('.approve-prompt');
                    const promptId = button.getAttribute('data-id');
                    const modalElement = document.getElementById('levelSelectionModal');

                    if (!modalElement) {
                        console.error('Level selection modal not found');
                        alert('Error: Modal not found. Please refresh the page and try again.');
                        return;
                    }

                    // Set the prompt ID in the form
                    const promptIdInput = document.getElementById('promptId');
                    if (!promptIdInput) {
                        console.error('Prompt ID input not found');
                        alert('Error: Form configuration error. Please try again.');
                        return;
                    }
                    promptIdInput.value = promptId;

                    // Set the form action
                    const approveForm = document.getElementById('approvePromptForm');
                    if (!approveForm) {
                        console.error('Approve form not found');
                        alert('Error: Form not found. Please refresh the page and try again.');
                        return;
                    }
                    approveForm.action = '/admin/prompt/' + promptId + '/approve';
                    // Also attach the row's button so we can find the row later
                    approveForm.dataset.buttonSelector = `.approve-prompt[data-id="${promptId}"]`;

                    // Initialize and show modal
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                }
            });

            // Handle form submission for approval with level selection
            const approveForm = document.getElementById('approvePromptForm');
            if (approveForm) {
                approveForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const levelSelect = document.getElementById('promptLevel');
                    if (!levelSelect || !levelSelect.value) {
                        alert('Please select a level');
                        return false;
                    }

                    // Get the form and create FormData
                    const form = e.target;
                    const formData = new FormData(form);
                    formData.append('level', levelSelect.value);

                    // Handle the form submission
                    handleFormSubmit(form, e);
                    return false;
                });
            } else {
                console.error('Approve form not found for event listener');
            }

            // Handle reject button click
            document.querySelectorAll('.reject-prompt').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (confirm('Are you sure you want to reject this prompt?')) {
                        const form = this.closest('form');
                        handleFormSubmit(form, e);
                    }
                });
            });

            // Initialize DataTable
            $('#appliedPromptsTable').DataTable({
                "paging": false,
                "searching": true,
                "ordering": true,
                "info": false,
                "responsive": true,
                "columnDefs": [
                    { "orderable": false, "targets": [6] } // Disable sorting on actions column
                ]
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        /* Ensure the dropdown container is positioned relative */
        .table-responsive {
            overflow: visible !important;
        }

        /* Make sure the table doesn't cause horizontal scroll */
        .table {
            width: 100% !important;
            margin-bottom: 0;
        }

        /* Style for the action cell */
        td:last-child {
            position: relative;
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
        }

        .dropdown-toggle .dot {
            width: 3px;
            height: 3px;
            background-color: currentColor;
            border-radius: 50%;
        }

        .dropdown-menu {
            min-width: 12rem;
            border: 1px solid rgba(0, 0, 0, .15);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
            padding: 0.5rem 0;
            z-index: 1050;
            background: #fff;
        }

        /* Ensure dropdown is not constrained by parent overflow */
        .card-body {
            overflow: visible !important;
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            cursor: pointer;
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
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .badge {
            font-size: 0.8em;
            padding: 0.4em 0.6em;
        }
    </style>
@endpush