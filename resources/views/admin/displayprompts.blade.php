@extends('layouts.admin')

@push('styles')
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #f9fafb;
            --text-color: #1f2937;
            --border-color: #e5e7eb;
        }

        body {
            background-color: #f3f4f6;
        }

        .prompt-card {
            height: 100%;
            display: flex;
            flex-direction: column;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            background: white;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .prompt-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border-color: var(--primary-color);
        }

        .prompt-card .card-body {
            flex: 1;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
        }

        .prompt-card .card-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .prompt-card .card-footer {
            background: linear-gradient(to right, #f9fafb, #f3f4f6);
            padding: 0.75rem 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .prompt-image {
            width: 100%;
            height: 200px;
            object-fit: contain;
            background-color: #f8f9fa;
            padding: 5px;
            border: 1px solid #eee;
            border-radius: 4px;
        }

        .prompt-text {
            white-space: pre-wrap;
            word-wrap: break-word;
            overflow-wrap: break-word;
            padding: 0.75rem;
            background: var(--secondary-color);
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.95rem;
            line-height: 1.5;
            color: var(--text-color);
            border: 1px solid var(--border-color);
        }

        /* Modal specific styles */
        .modal-body .prompt-text {
            max-height: none;
            white-space: pre-wrap;
            word-break: break-word;
            background: #f8fafc;
            border-left: 3px solid var(--primary-color);
            padding: 1rem;
            margin: 0.5rem 0;
        }

        .modal-body img {
            max-width: 100%;
            height: auto;
            max-height: 60vh;
            object-fit: contain;
            display: block;
            margin: 1rem auto;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid var(--border-color);
        }

        .truncated-text {
            position: relative;
            max-height: 4.5em;
            overflow: hidden;
            line-height: 1.5;
            word-break: break-word;
            background: #f8fafc;
            border-left: 3px solid var(--primary-color);
        }

        .truncated-text::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2.5em;
            background: linear-gradient(to bottom,
                    rgba(255, 255, 255, 0) 0%,
                    rgba(255, 255, 255, 0.9) 70%,
                    white 100%);
        }

        .view-prompt-btn {
            margin-top: 10px;
            width: 100%;
        }

        .like-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 1.5rem;
            color: #ccc;
            cursor: pointer;
            transition: color 0.3s ease;
            z-index: 10;
        }

        .like-icon:hover {
            color: #ff6b6b;
        }

        .like-icon.liked {
            color: #e74c3c;
        }

        .prompt-card {
            position: relative;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid admin-content">
        <div class="row">
            <div class="col-12">
                <h1 class="h3 mb-4 text-gray-800">AI Prompts</h1>
            </div>
        </div>

        <div class="row">
            @foreach($prompts as $prompt)
                <div class="col-md-6 mb-4">
                    <div class="card prompt-card" data-modal-id="promptModal{{ $prompt->id }}">
                        <i class="fas fa-heart like-icon {{ $prompt->is_liked ? 'liked' : '' }}"
                            data-prompt-id="{{ $prompt->id }}"></i>
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-code me-2"></i>Prompt
                            </h5>
                            <div class="mb-3 flex-grow-1 d-flex flex-column">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2">Preview</span>
                                    <small class="text-muted">Click to view full details</small>
                                </div>
                                <div class="prompt-text truncated-text flex-grow-1">{!! $prompt->input_text !!}</div>
                            </div>
                        </div>
                        <div class="card-footer text-left">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle me-2 text-muted"></i>
                                    <small class="text-muted">
                                        {{ $prompt->created_by ?? 'Unknown' }}
                                    </small>
                                </div>
                                <div>
                                    @if($prompt->category)
                                        <span class="badge bg-info text-dark ms-2">{{ $prompt->category }}</span>
                                    @endif
                                    @php
                                        $levelBadgeClass = [
                                            'beginner' => 'bg-success',
                                            'intermediate' => 'bg-warning',
                                            'expert' => 'bg-danger'
                                        ][$prompt->level] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $levelBadgeClass }} me-2">{{ ucfirst($prompt->level) }}</span>
                                    <span class="badge bg-primary">
                                        {{ $prompt->price > 0 ? '₹' . number_format($prompt->price, 0) : 'Free' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-12">
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center mb-0">
                        {{-- Previous Page Link --}}
                        @if ($prompts->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $prompts->previousPageUrl() }}" rel="prev">&laquo;</a>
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
                                <a class="page-link" href="{{ $prompts->nextPageUrl() }}" rel="next">&raquo;</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">&raquo;</span>
                            </li>
                        @endif
                    </ul>
                    <div class="text-center text-muted small mt-2">
                        Showing {{ $prompts->firstItem() }} to {{ $prompts->lastItem() }} of {{ $prompts->total() }} entries
                    </div>
                </nav>
            </div>
        </div>

        @foreach($prompts as $prompt)
            <!-- Modal -->
            <div class="modal fade" id="promptModal{{ $prompt->id }}" tabindex="-1"
                aria-labelledby="promptModalLabel{{ $prompt->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="promptModalLabel{{ $prompt->id }}">
                                Prompt Details
                                @if($prompt->category)
                                    <span class="badge bg-info text-dark ms-2">{{ $prompt->category }}</span>
                                @endif
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6>Input:</h6>
                                    <div>
                                        @php
                                            $levelBadgeClass = [
                                                'beginner' => 'bg-success',
                                                'intermediate' => 'bg-warning',
                                                'expert' => 'bg-danger'
                                            ][$prompt->level] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $levelBadgeClass }} me-2">{{ ucfirst($prompt->level) }}</span>
                                        <span class="badge bg-primary">
                                            {{ $prompt->price > 0 ? '₹' . number_format($prompt->price, 0) : 'Free' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="prompt-text bg-light p-3 rounded">{!! $prompt->input_text !!}</div>
                            </div>
                            @if($prompt->output_text)
                                <div class="mb-4">
                                    <h6>Output:</h6>
                                    <div class="prompt-text bg-light p-3 rounded">{!! $prompt->output_text !!}</div>
                                </div>
                            @endif
                            @if($prompt->process)
                                <div class="mb-4">
                                    <h6>Process:</h6>
                                    <div class="prompt-text bg-light p-3 rounded">{!! $prompt->process !!}</div>
                                </div>
                            @endif
                            @if($prompt->output_image)
                                <div class="mb-3">
                                    <h6>Generated Image:</h6>
                                    @php
                                        $imagePath = 'prompt_images/' . basename($prompt->output_image);
                                        $fullPath = 'storage/' . $imagePath;
                                    @endphp
                                    @if(file_exists(public_path($fullPath)))
                                        <img src="{{ asset($fullPath) }}" alt="Output Image" class="img-fluid rounded d-block mx-auto">
                                    @else
                                        <div class="alert alert-warning">
                                            Image not found at: {{ $fullPath }}
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @push('scripts')
        <script>
            // Function to handle card clicks
            document.addEventListener('DOMContentLoaded', function () {
                // Add click handler to all prompt cards
                document.querySelectorAll('.prompt-card').forEach(card => {
                    card.addEventListener('click', function (event) {
                        // Prevent modal opening if like icon is clicked
                        if (event.target.classList.contains('like-icon')) {
                            return;
                        }
                        // Get the modal ID from the data attribute
                        const modalId = this.getAttribute('data-modal-id');
                        if (modalId) {
                            const modalElement = document.getElementById(modalId);
                            if (modalElement) {
                                const modal = new bootstrap.Modal(modalElement);
                                modal.show();
                            }
                        }
                    });
                });

                // Add click handler to like icons
                document.querySelectorAll('.like-icon').forEach(icon => {
                    icon.addEventListener('click', function (e) {
                        e.stopPropagation(); // Prevent card click
                        const promptId = this.getAttribute('data-prompt-id');
                        const isLiked = this.classList.contains('liked');
                        const url = `{{ url('/prompts') }}/${promptId}/like`;

                        // Get CSRF token
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                        const method = isLiked ? 'DELETE' : 'POST';
                        const body = method === 'POST' ? JSON.stringify({ prompt_id: promptId }) : null;

                        fetch(url, {
                            method: method,
                            headers: {
                                'X-CSRF-TOKEN': token,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                                ...(body && { 'Content-Type': 'application/json' })
                            },
                            body: body
                        })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                                }
                                return response.json();
                            })
                            .then(data => {
                                if (data.success) {
                                    this.classList.toggle('liked', data.liked);
                                } else {
                                    alert(data.error || 'Something went wrong');
                                    // Revert toggle if error
                                    this.classList.toggle('liked', isLiked);
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('Error occurred while processing like/unlike: ' + error.message);
                                // Revert toggle if error
                                this.classList.toggle('liked', isLiked);
                            });
                    });
                });
            });
        </script>
    @endpush

@endsection