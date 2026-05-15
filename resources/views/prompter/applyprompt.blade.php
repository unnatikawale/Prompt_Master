@extends('layouts.admin2')

@section('content')
    @push('styles')
        <!-- Summernote CSS -->
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
        <style>
            .note-editor .note-toolbar .note-color-all .note-dropdown-menu,
            .note-popover .popover-content .note-color-all .note-dropdown-menu {
                min-width: 340px;
            }
        </style>
    @endpush

    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">Manage Prompts</div>

                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <strong>There were some problems with your submission:</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('prompter.prompt.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="form-group mb-3">
                                    <label for="input_text">Input Text</label>
                                    <textarea name="input_text" id="input_text"
                                        class="form-control @error('input_text') is-invalid @enderror"
                                        rows="4">{{ old('input_text') }}</textarea>
                                    @error('input_text')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="output_text">Output Text</label>
                                    <textarea name="output_text" id="output_text"
                                        class="form-control @error('output_text') is-invalid @enderror"
                                        rows="4">{{ old('output_text') }}</textarea>
                                    @error('output_text')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="process">Process</label>
                                    <textarea name="process" id="process"
                                        class="form-control @error('process') is-invalid @enderror" rows="4"
                                        placeholder="Describe the process to use this prompt">{{ old('process') }}</textarea>
                                    @error('process')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="images">Output Images (Optional)</label>
                                    <input type="file" name="images[]" id="images"
                                        class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                                        accept="image/*" multiple>
                                    @error('images')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                    @error('images.*')
                                        <span class="invalid-feedback d-block"
                                            role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <!-- <div class="form-group mb-3">
                                            <label class="d-block">Pricing</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="pricing_type" id="pricing_free" value="free" {{ old('pricing_type', 'free') === 'free' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="pricing_free">Free</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="pricing_type" id="pricing_paid" value="paid" {{ old('pricing_type') === 'paid' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="pricing_paid">Paid</label>
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="price">Price (in INR)</label>
                                            <div class="input-group">
                                                <span class="input-group-text">₹</span>
                                                <input
                                                    type="number"
                                                    name="price"
                                                    id="price"
                                                    class="form-control @error('price') is-invalid @enderror"
                                                    min="0"
                                                    step="0.01"
                                                    value="{{ old('price', 0) }}"
                                                    placeholder="0"
                                                    {{ old('pricing_type', 'free') === 'free' ? 'disabled' : '' }}
                                                    required
                                                >
                                                @error('price')
                                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                            <small class="form-text text-muted">Enter 0 for free prompts</small>
                                        </div> -->

                                <div class="form-group mb-3">
                                    <label for="category_id">Category (Optional)</label>
                                    <select name="category_id" id="category_id"
                                        class="form-control @error('category_id') is-invalid @enderror">
                                        <option value="">-- Select a Category --</option>
                                        @foreach($categories as $id => $name)
                                            <option value="{{ $id }}" {{ old('category_id') == $id ? 'selected' : '' }}>
                                                {{ $name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary">Save Prompt</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function () {
            var toolbarOptions = [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ];

            $('#input_text').summernote({
                placeholder: 'Enter input text here...',
                tabsize: 2,
                height: 200,
                toolbar: toolbarOptions
            });

            $('#output_text').summernote({
                placeholder: 'Enter output text here...',
                tabsize: 2,
                height: 200,
                toolbar: toolbarOptions
            });
        });
    </script>
@endpush