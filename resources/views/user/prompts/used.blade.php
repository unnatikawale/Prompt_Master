@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('user.partials.sidebar')
        

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">My Used Prompts</h1>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($usedPrompts->isEmpty())
                <div class="alert alert-info">
                    You haven't used any prompts yet.
                </div>
            @else
                <div class="row row-cols-1 row-cols-md-2 g-4">
                    @foreach($usedPrompts as $usedPrompt)
                        @if($usedPrompt->prompt)
                        <div class="col">
                            <div class="card h-100">
                                @if($usedPrompt->prompt->output_image)
                                    <img src="{{ asset('storage/' . $usedPrompt->prompt->output_image) }}" class="card-img-top" alt="Prompt output">
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $usedPrompt->prompt->input_text }}</h5>
                                    <p class="card-text">{{ $usedPrompt->prompt->output_text }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            Used on: {{ $usedPrompt->used_at->format('M d, Y') }}
                                        </small>
                                        <span class="badge bg-primary">{{ $usedPrompt->category ?? 'General' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $usedPrompts->links() }}
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
