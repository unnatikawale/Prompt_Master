@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row mx-0">
        <div class="col-12 px-0 px-md-3">
            <div class="card mb-4">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center">
                    <h4 class="mb-3 mb-md-0">Edit Video Category: {{ $videoCategory->title }}</h4>
                    <a href="{{ route('admin.video-categories.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Categories
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.video-categories.update', $videoCategory->id) }}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-12 col-md-8 col-lg-6 mx-auto">
                                <div class="form-group mb-4">
                                    <label for="title" class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title', $videoCategory->title) }}" 
                                           required
                                           placeholder="Enter category title">
                                    @error('title')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <label for="caption" class="form-label fw-bold">Caption</label>
                                    <textarea class="form-control @error('caption') is-invalid @enderror" 
                                            id="caption" 
                                            name="caption" 
                                            rows="2"
                                            placeholder="Enter a short description">{{ old('caption', $videoCategory->caption) }}</textarea>
                                    @error('caption')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <label for="iframe_code" class="form-label fw-bold">Video Link <span class="text-danger">*</span></label>
                                    <textarea class="form-control font-monospace small @error('iframe_code') is-invalid @enderror" 
                                            id="iframe_code" 
                                            name="iframe_code" 
                                            rows="4" 
                                            required
                                            placeholder='https://www.youtube.com/embed/VIDEO_ID'>{{ old('iframe_code', $videoCategory->iframe_code) }}</textarea>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i> Paste the link from YouTube, Vimeo, or other video platforms
                                    </div>
                                    @error('iframe_code')
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-3 border-top">
                                    <a href="{{ route('admin.video-categories.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-1"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="fas fa-save me-1"></i> Update Category
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Video Preview Section -->
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Video Preview</h4>
                </div>
                <div class="card-body p-0">
                    <div class="ratio ratio-16x9 bg-light">
                        @if($videoCategory->iframe_code)
                            {!! $videoCategory->iframe_code !!}
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                <div class="text-center p-4">
                                    <i class="fas fa-video-slash fa-3x text-muted mb-3"></i>
                                    <p class="mb-0">No video to preview. Update the video link above.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Auto-resize the iframe to be responsive
document.addEventListener('DOMContentLoaded', function() {
    const iframeCode = document.getElementById('iframe_code');
    if (iframeCode) {
        iframeCode.addEventListener('input', function() {
            const preview = document.querySelector('.preview-container');
            if (preview) {
                preview.innerHTML = this.value;
                // Make all iframes in preview responsive
                const iframes = preview.querySelectorAll('iframe');
                iframes.forEach(iframe => {
                    iframe.style.width = '100%';
                    iframe.style.height = '100%';
                    iframe.style.border = 'none';
                });
            }
        });
    }
});
</script>
@endpush
@endsection