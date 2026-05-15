@extends('layouts.admin')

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
<div class="container admin-content">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Manage Prompts</div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                    
                        </div>
                    @endif

                    <form action="{{ route('admin.prompt.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="form-group mb-3">
                            <label for="input_text">Input Text</label>
                            <textarea name="input_text" id="input_text" class="form-control @error('input_text') is-invalid @enderror" rows="4">{{ old('input_text') }}</textarea>
                            @error('input_text')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="category">Category (Optional)</label>
                            <select name="category" id="category" class="form-control @error('category') is-invalid @enderror">
                                <option value="">-- Select a Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->name }}" {{ old('category') == $category->name ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="output_text">Output Text</label>
                            <textarea name="output_text" id="output_text" class="form-control @error('output_text') is-invalid @enderror" rows="4">{{ old('output_text') }}</textarea>
                            @error('output_text')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="process">Process</label>
                            <textarea name="process" id="process" class="form-control @error('process') is-invalid @enderror" rows="4" placeholder="Describe the process to use this prompt">{{ old('process') }}</textarea>
                            @error('process')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="output_image">Output Image (Optional)</label>
                            <input type="file" name="output_image" id="output_image" class="form-control-file @error('output_image') is-invalid @enderror" accept="image/*">
                            @error('output_image')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label>Difficulty Level</label>
                            @foreach($levels as $level)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="level" id="level-{{ $level->id }}" 
                                           value="{{ strtolower($level->name) }}" 
                                           {{ old('level', 'beginner') == strtolower($level->name) ? 'checked' : '' }}
                                           required>
                                    <label class="form-check-label" for="level-{{ $level->id }}">
                                        {{ ucfirst($level->name) }}
                                    </label>
                                </div>
                            @endforeach
                            @error('level')
                                <span class="text-danger" style="font-size: 0.875em;">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary">
                                Save Prompt
                            </button>
                        </div>
                    </form>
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
    $(document).ready(function() {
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

        $('#process').summernote({
            placeholder: 'Describe the process to use this prompt...',
            tabsize: 2,
            height: 200,
            toolbar: toolbarOptions
        });
        
        // Additional JavaScript can be added here if needed
    });
</script>
@endpush