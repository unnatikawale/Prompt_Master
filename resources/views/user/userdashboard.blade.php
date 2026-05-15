@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->


            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div
                    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">AI Prompts</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">

                        </div>
                    </div>
                </div>

                <!-- Search and Filter -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" id="searchInput" class="form-control" placeholder="Search prompts...">
                            <button class="btn btn-outline-secondary" type="button" id="searchButton">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="categoryFilter">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}">{{ ucfirst($category) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="levelFilter">
                            <option value="">All Levels</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="expert">Expert</option>
                        </select>
                    </div>
                </div>

                <!-- Prompts Grid -->
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="promptsContainer">
                    @forelse($prompts as $prompt)
                        <div class="col prompt-card" data-category="{{ strtolower($prompt->category) }}"
                            data-level="{{ strtolower($prompt->level) }}"
                            data-search="{{ strtolower(strip_tags($prompt->input_text)) }} {{ strtolower(strip_tags($prompt->output_text ?? '')) }}">
                            <div class="card h-100 shadow-sm premium-card">
                                @if(($prompt->price ?? 0) > 0)
                                    <div class="premium-badge" title="Premium">
                                        <i class="fas fa-crown"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-primary">{{ ucfirst($prompt->category) }}</span>
                                        <span
                                            class="badge bg-{{ $prompt->level === 'beginner' ? 'success' : ($prompt->level === 'intermediate' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($prompt->level) }}
                                        </span>
                                    </div>
                                    <h5 class="card-title text-truncate" title="{{ strip_tags($prompt->input_text) }}">
                                        {{ Str::limit(strip_tags($prompt->input_text), 60) }}
                                    </h5>
                                    @if($prompt->output_text)
                                        <div class="prompt-output mb-2"
                                            style="max-height: 100px; overflow: hidden; position: relative;">
                                            <p class="card-text text-muted small">
                                                {{ Str::limit(strip_tags($prompt->output_text), 150) }}
                                            </p>
                                            <div class="fade-out"></div>
                                        </div>
                                    @endif
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <small class="text-muted">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            {{ $prompt->created_at->format('M d, Y') }}
                                        </small>
                                        @if($prompt->price > 0)
                                            <span class="badge bg-success">${{ number_format($prompt->price, 2) }}</span>
                                        @else
                                            <span class="badge bg-secondary">Free</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="d-flex justify-content-end">
                                        @php $planCover = ($userPlanPrice ?? 0) >= ($prompt->price ?? 0); @endphp
                                        @if($planCover)
                                            <a href="#" class="btn btn-sm btn-outline-primary use-prompt" data-bs-toggle="modal"
                                                data-bs-target="#usePromptModal" data-prompt-id="{{ $prompt->id }}"
                                                data-prompt-title="{{ Str::limit($prompt->input_text, 100) }}"
                                                data-prompt-content="{{ $prompt->input_text }}"
                                                data-prompt-category="{{ $prompt->category }}"
                                                data-prompt-output="{{ $prompt->output_text }}"
                                                data-prompt-image="{{ $prompt->output_image ? asset('storage/' . $prompt->output_image) : '' }}">
                                                <i class="fas fa-play"></i> Use Prompt
                                            </a>
                                        @else
                                            <a href="{{ route('user.plans') }}" class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-shopping-cart"></i>
                                                {{ ($userPlanPrice ?? 0) > 0 ? 'Upgrade Plan' : 'Buy Plan' }}
                                            </a>
                                        @endif
                                        @if(isset($user) && ($user['id'] == $prompt->created_by || ($user['is_admin'] ?? false)))
                                            <a href="#" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info">
                                No prompts found. Create your first prompt to get started!
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($prompts->hasPages())
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-5">
                        <div class="mb-3 mb-md-0 text-muted">
                            Showing {{ $prompts->firstItem() ?? 0 }} to {{ $prompts->lastItem() ?? 0 }} of
                            {{ $prompts->total() }} results
                        </div>
                        <nav aria-label="Page navigation">
                            <ul class="pagination mb-0">
                                {{-- Previous Page Link --}}
                                @if ($prompts->onFirstPage())
                                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                                        <span class="page-link" aria-hidden="true">&lsaquo;</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $prompts->previousPageUrl() }}" rel="prev"
                                            aria-label="@lang('pagination.previous')">&lsaquo;</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($prompts->getUrlRange(1, $prompts->lastPage()) as $page => $url)
                                    @if ($page == $prompts->currentPage())
                                        <li class="page-item active" aria-current="page">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($prompts->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $prompts->nextPageUrl() }}" rel="next"
                                            aria-label="@lang('pagination.next')">&rsaquo;</a>
                                    </li>
                                @else
                                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                                        <span class="page-link" aria-hidden="true">&rsaquo;</span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                @endif
            </main>
        </div>
    </div>

    <!-- Use Prompt Modal -->
    <div class="modal fade" id="usePromptModal" tabindex="-1" aria-labelledby="usePromptModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="usePromptModalLabel">Use Prompt</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="prompt-details mb-4">
                                <h5 id="usePromptTitle"></h5>
                                <div class="d-flex gap-2 mb-3">
                                    <span class="badge bg-primary" id="usePromptCategory"></span>
                                    <span class="badge bg-success">Free</span>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Prompt Content</label>
                                    <div class="border p-3 rounded bg-light prompt-content mb-3" id="usePromptContent">
                                    </div>

                                    <label class="form-label">Output</label>
                                    <div class="border p-3 rounded bg-light prompt-output mb-3" id="usePromptOutput"></div>

                                    <div class="prompt-image-container text-center" id="usePromptImageContainer">
                                        <!-- Image will be inserted here by JavaScript -->
                                    </div>
                                </div>
                                <button class="btn btn-primary w-100" id="usePromptBtn">
                                    <i class="fas fa-play me-2"></i>Use Prompt
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Buy Prompt Modal -->
    <div class="modal fade" id="buyPromptModal" tabindex="-1" aria-labelledby="buyPromptModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="buyPromptModalLabel">Buy Prompt</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5 id="promptTitle"></h5>
                            <div class="d-flex gap-2 mb-3">
                                <span class="badge bg-primary" id="promptCategory"></span>
                                <span class="badge bg-success" id="promptLevel"></span>
                                <span class="badge bg-info" id="promptPrice"></span>
                            </div>
                            <div class="prompt-details mb-4">
                                <h6>Prompt Details:</h6>
                                <div class="border p-3 rounded bg-light prompt-content mb-3" id="promptContent"></div>

                                <h6>Output:</h6>
                                <div class="border p-3 rounded bg-light prompt-output mb-3" id="promptOutput"></div>

                                <div class="prompt-image-container text-center" id="promptImageContainer">
                                    <!-- Image will be inserted here by JavaScript -->
                                </div>
                            </div>

                            <div class="payment-section">
                                <h6>Payment Method</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="creditCard"
                                        checked>
                                    <label class="form-check-label" for="creditCard">
                                        Credit/Debit Card
                                    </label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="paypal">
                                    <label class="form-check-label" for="paypal">
                                        PayPal
                                    </label>
                                </div>
                                <button class="btn btn-success w-100" id="confirmPurchase">
                                    <i class="fas fa-lock me-2"></i>Confirm Purchase
                                </button>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <h6>Recommended Prompts</h6>
                            <div class="list-group" id="recommendedPrompts">
                                <!-- Recommended prompts will be loaded here -->
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Prompt Modal -->
    <div class="modal fade" id="viewPromptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Prompt Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>Input:</h6>
                    <div class="bg-light p-3 rounded" id="modalPromptInput"></div>
                    <h6 class="mt-3">Output:</h6>
                    <div class="bg-light p-3 rounded" id="modalPromptOutput"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .prompt-card {
            transition: transform 0.2s ease-in-out;
        }

        .prompt-card:hover {
            transform: translateY(-5px);
        }

        .fade-out {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30px;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.9) 100%);
        }

        .prompt-output {
            position: relative;
            white-space: pre-wrap;
            min-height: 50px;
        }

        .prompt-image-container {
            margin: 15px 0;
        }

        .prompt-image-container img {
            max-width: 100%;
            height: auto;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }

        .card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }

        /* Premium crown badge */
        .premium-card {
            position: relative;
        }

        .premium-badge {
            position: absolute;
            bottom: 12px;
            left: 12px;
            width: 28px;
            height: 28px;
            border-radius: 14px;
            background: #1f1f24;
            /* dark circle */
            color: #f2b84b;
            /* gold crown */
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            z-index: 2;
        }

        .premium-badge i {
            font-size: 14px;
            line-height: 1;
        }

        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
        }

        .form-select,
        .form-control {
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }

        /* Buy Prompt Modal Styles */
        .prompt-details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .prompt-details h6 {
            color: #495057;
            margin-bottom: 10px;
        }

        #recommendedPrompts {
            max-height: 400px;
            overflow-y: auto;
        }

        #recommendedPrompts .list-group-item {
            border-left: none;
            border-right: none;
        }

        #recommendedPrompts .list-group-item:first-child {
            border-top: none;
        }

        #recommendedPrompts .list-group-item:hover {
            background-color: #f8f9fa;
        }

        .payment-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }

        /* Disable text selection */
        .card,
        .modal-content {
            -webkit-user-select: none;
            /* Safari */
            -moz-user-select: none;
            /* Firefox */
            -ms-user-select: none;
            /* IE10+/Edge */
            user-select: none;
            /* Standard */
        }

        /* Make prompt content not selectable */
        .prompt-content,
        #promptContent,
        .prompt-details {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Function to show alert messages
        function showAlert(type, message) {
            // Create alert element
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
            alertDiv.style.zIndex = '1100';
            alertDiv.role = 'alert';
            alertDiv.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `;

            // Add to body
            document.body.appendChild(alertDiv);

            // Auto remove after 5 seconds
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alertDiv);
                bsAlert.close();
            }, 5000);
        }

        // Function to load recommended prompts
        async function loadRecommendedPrompts(category, currentPromptId, container) {
            try {
                // This is a placeholder - replace with your actual API endpoint
                const response = await fetch(`/api/prompts/recommended?category=${category}&exclude=${currentPromptId}&limit=3`);
                const prompts = await response.json();

                let html = '';
                if (prompts.length > 0) {
                    prompts.forEach(prompt => {
                        html += `
                                <a href="#" class="list-group-item list-group-item-action" data-prompt-id="${prompt.id}">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">${prompt.title}</h6>
                                        <small>${prompt.price > 0 ? '$' + prompt.price.toFixed(2) : 'Free'}</small>
                                    </div>
                                    <small class="text-muted">${prompt.category}</small>
                                </a>`;
                    });
                } else {
                    html = '<div class="alert alert-info">No recommendations available</div>';
                }

                container.innerHTML = html;

                // Add click event to recommended prompts
                container.querySelectorAll('.list-group-item').forEach(item => {
                    item.addEventListener('click', function (e) {
                        e.preventDefault();
                        const promptId = this.getAttribute('data-prompt-id');
                        // Here you can implement the logic to show the selected prompt
                        console.log('Selected prompt ID:', promptId);
                    });
                });

            } catch (error) {
                console.error('Error loading recommended prompts:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading recommendations</div>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            const levelFilter = document.getElementById('levelFilter');
            const promptCards = document.querySelectorAll('.prompt-card');

            function filterPrompts() {
                const searchTerm = searchInput.value.toLowerCase();
                const category = categoryFilter.value.toLowerCase();
                const level = levelFilter.value.toLowerCase();

                promptCards.forEach(card => {
                    const cardCategory = card.getAttribute('data-category') || '';
                    const cardLevel = card.getAttribute('data-level') || '';
                    const cardSearch = card.getAttribute('data-search') || '';

                    const matchesSearch = searchTerm === '' || cardSearch.includes(searchTerm);
                    const matchesCategory = category === '' || cardCategory === category;
                    const matchesLevel = level === '' || cardLevel === level;

                    if (matchesSearch && matchesCategory && matchesLevel) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }

            searchInput.addEventListener('input', filterPrompts);
            categoryFilter.addEventListener('change', filterPrompts);
            levelFilter.addEventListener('change', filterPrompts);

            // Handle use prompt modal
            const usePromptModal = document.getElementById('usePromptModal');
            if (usePromptModal) {
                usePromptModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const modalBody = document.querySelector('#usePromptModal .modal-body');
                    modalBody.setAttribute('data-prompt-id', button.getAttribute('data-prompt-id'));

                    document.getElementById('usePromptTitle').innerHTML = button.getAttribute('data-prompt-title');
                    document.getElementById('usePromptCategory').textContent = button.getAttribute('data-prompt-category');
                    document.getElementById('usePromptContent').innerHTML = button.getAttribute('data-prompt-content');

                    // Set output text
                    const outputText = button.getAttribute('data-prompt-output') || 'No output available';
                    document.getElementById('usePromptOutput').innerHTML = outputText;

                    // Set image if available
                    const imageUrl = button.getAttribute('data-prompt-image');
                    const imageContainer = document.getElementById('usePromptImageContainer');
                    if (imageUrl) {
                        imageContainer.innerHTML = `
                                <img src="${imageUrl}" alt="Prompt output" class="img-fluid rounded" style="max-height: 300px;">
                                <div class="mt-2">
                                    <a href="${imageUrl}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-expand me-1"></i>View Full Size
                                    </a>
                                </div>
                            `;
                    } else {
                        imageContainer.innerHTML = '';
                    }
                });
            }

            // Handle use prompt button
            document.getElementById('usePromptBtn')?.addEventListener('click', async function () {
                const button = this;
                const modalBody = document.querySelector('#usePromptModal .modal-body');
                const promptId = modalBody.getAttribute('data-prompt-id');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                if (!promptId) {
                    console.error('No prompt ID found');
                    showAlert('error', 'Error: No prompt selected');
                    return;
                }

                // Save original button state
                const originalHtml = button.innerHTML;
                const originalClass = button.className;

                // Set loading state
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Processing...';

                try {
                    // Make the API call to record prompt usage
                    const response = await fetch('/prompts/use', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            prompt_id: promptId,
                            _token: csrfToken
                        })
                    });

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Failed to record prompt usage');
                    }

                    // Enable text selection
                    const contentElements = document.querySelectorAll('#usePromptContent, #usePromptOutput');
                    contentElements.forEach(el => {
                        el.style.userSelect = 'text';
                        el.style.webkitUserSelect = 'text';
                        el.style.cursor = 'text';
                    });

                    // Update button to show success
                    button.innerHTML = '<i class="fas fa-check-circle me-2"></i>Ready to Copy';
                    button.className = originalClass.replace('btn-primary', 'btn-success');

                    // Show success message
                    showAlert('success', 'Prompt is ready to use!');

                } catch (error) {
                    console.error('Error:', error);

                    // Show error message
                    showAlert('danger', error.message || 'An error occurred. Please try again.');

                    // Reset button state
                    button.innerHTML = originalHtml;
                    button.className = originalClass;
                    button.disabled = false;
                }
            });

            // Handle buy prompt modal
            const buyPromptModal = document.getElementById('buyPromptModal');
            if (buyPromptModal) {
                buyPromptModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const promptId = button.getAttribute('data-prompt-id');
                    const promptTitle = button.getAttribute('data-prompt-title');
                    const promptCategory = button.getAttribute('data-prompt-category');
                    const promptLevel = button.getAttribute('data-prompt-level');
                    const promptPrice = button.getAttribute('data-prompt-price');

                    // Update modal content
                    document.getElementById('promptTitle').textContent = promptTitle;
                    document.getElementById('promptCategory').textContent = promptCategory;
                    document.getElementById('promptLevel').textContent = promptLevel;
                    document.getElementById('promptPrice').textContent = promptPrice;
                    document.getElementById('promptContent').innerHTML = promptTitle;

                    // Set output text
                    const outputText = button.getAttribute('data-prompt-output') || 'No output available';
                    document.getElementById('promptOutput').innerHTML = outputText;

                    // Set image if available
                    const imageUrl = button.getAttribute('data-prompt-image');
                    const imageContainer = document.getElementById('promptImageContainer');
                    if (imageUrl) {
                        imageContainer.innerHTML = `
                                <h6 class="mt-3">Output Image:</h6>
                                <img src="${imageUrl}" alt="Prompt output" class="img-fluid rounded border" style="max-height: 200px;">
                                <div class="mt-2">
                                    <a href="${imageUrl}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-expand me-1"></i>View Full Size
                                    </a>
                                </div>
                            `;
                    } else {
                        imageContainer.innerHTML = '';
                    }

                    // Update button text based on price
                    const confirmBtn = document.getElementById('confirmPurchase');
                    if (promptPrice === 'Free') {
                        confirmBtn.innerHTML = '<i class="fas fa-check me-2"></i>Get Prompt';
                    } else {
                        confirmBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Confirm Purchase';
                    }

                    // Load recommended prompts
                    const recommendedContainer = document.getElementById('recommendedPrompts');
                    loadRecommendedPrompts(promptCategory, promptId, recommendedContainer);
                });

                // Handle purchase confirmation
                document.getElementById('confirmPurchase').addEventListener('click', function () {
                    const promptPrice = document.getElementById('promptPrice').textContent;
                    if (promptPrice === 'Free') {
                        // Handle free prompt
                        alert('You can now use this prompt!');
                        // You can implement any additional logic for free prompts
                    } else {
                        // Handle paid prompt
                        alert('Purchase functionality will be implemented here');
                        // You can add AJAX call to your backend to process the purchase
                    }
                });
            }

            // Handle view modal
            const viewButtons = document.querySelectorAll('.view-prompt');
            viewButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const input = this.getAttribute('data-input');
                    const output = this.getAttribute('data-output');

                    document.getElementById('modalPromptInput').innerHTML = input;
                    document.getElementById('modalPromptOutput').innerHTML = output || 'No output available';

                    const modal = new bootstrap.Modal(document.getElementById('viewPromptModal'));
                    modal.show();
                });
            });
        });
    </script>
@endpush