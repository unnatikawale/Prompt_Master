@extends('layouts.admin2')

@section('content')
@include('prompter.partials.promptertopbar')

    @if(session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    <!-- Tabs: Prompt, Option 2, Option 3, Option 4 -->
    <div class="card">
        <div class="card-header pb-0 bg-white">
            <ul class="nav nav-tabs card-header-tabs" id="pmTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="prompt-tab" data-bs-toggle="tab" data-bs-target="#prompt" type="button" role="tab" aria-controls="prompt" aria-selected="true">Prompt</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="opt2-tab" data-bs-toggle="tab" data-bs-target="#opt2" type="button" role="tab" aria-controls="opt2" aria-selected="false">Option 2</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="opt3-tab" data-bs-toggle="tab" data-bs-target="#opt3" type="button" role="tab" aria-controls="opt3" aria-selected="false">Option 3</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="opt4-tab" data-bs-toggle="tab" data-bs-target="#opt4" type="button" role="tab" aria-controls="opt4" aria-selected="false">Option 4</button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="pmTabsContent">
                <div class="tab-pane fade show active" id="prompt" role="tabpanel" aria-labelledby="prompt-tab">
                    <h5 class="mb-3">Quick Prompt</h5>
                    <form>
                        <div class="mb-3">
                            <label for="quickPrompt" class="form-label">Write something...</label>
                            <textarea id="quickPrompt" class="form-control" rows="4" placeholder="Describe your idea or prompt here"></textarea>
                        </div>
                        <button type="button" class="btn btn-primary">Save Draft</button>
                    </form>
                </div>
                <div class="tab-pane fade" id="opt2" role="tabpanel" aria-labelledby="opt2-tab">
                    <div class="text-muted">Option 2 content goes here.</div>
                </div>
                <div class="tab-pane fade" id="opt3" role="tabpanel" aria-labelledby="opt3-tab">
                    <div class="text-muted">Option 3 content goes here.</div>
                </div>
                <div class="tab-pane fade" id="opt4" role="tabpanel" aria-labelledby="opt4-tab">
                    <div class="text-muted">Option 4 content goes here.</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.admin2')

@section('content')

@endsection