@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('user.partials.sidebar')

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Prompts Purchased</h1>
            </div>
            @if(isset($purchasedPrompts) && $purchasedPrompts->count())
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Prompt</th>
                                <th>Category</th>
                                <th>Level</th>
                                <th>Price</th>
                                <th>Used At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchasedPrompts as $index => $usage)
                                @php($prompt = $usage->prompt)
                                <tr>
                                    <td>{{ $purchasedPrompts->firstItem() + $index }}</td>
                                    <td>
                                        <div class="fw-semibold">
                                            {{ \Illuminate\Support\Str::limit($prompt->input_text ?? $usage->input_text, 80) }}
                                        </div>
                                        @if(!empty($prompt?->output_text))
                                            <div class="text-muted small">
                                                Output: {{ \Illuminate\Support\Str::limit($prompt->output_text, 100) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $usage->category ?? ($prompt->category ?? '-') }}</td>
                                    <td>{{ $usage->level ?? ($prompt->level ?? '-') }}</td>
                                    <td>
                                        <span class="badge bg-success">{{ number_format((float)($usage->price ?? 0), 2) }}</span>
                                    </td>
                                    <td>{{ optional($usage->used_at)->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div>
                    {{ $purchasedPrompts->withQueryString()->links() }}
                </div>
            @else
                <div class="alert alert-info">
                    You haven't purchased any prompts yet.
                </div>
            @endif
        </main>
    </div>
</div>
@endsection

