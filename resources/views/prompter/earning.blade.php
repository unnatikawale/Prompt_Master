@extends('layouts.admin2')

@section('content')
<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>My Uploaded Prompts</span>
                        <a href="{{ route('prompter.prompt.create') }}" class="btn btn-primary btn-sm">Add New Prompt</a>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if($prompts->count() === 0)
                            <div class="text-center p-5">
                                <p class="mb-3">You haven't uploaded any prompts yet.</p>
                                <a href="{{ route('prompter.prompt.create') }}" class="btn btn-outline-primary">Upload your first prompt</a>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Input</th>
                                            <th>Category</th>
                                            <th>Level</th>
                                            <th>Price (₹)</th>
                                            <th>Likes</th>
                                            <th>Created</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($prompts as $idx => $prompt)
                                            <tr>
                                                <td>{{ $prompts->firstItem() + $idx }}</td>
                                                <td style="max-width: 360px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ strip_tags($prompt->input_text) }}">
                                                    {!! $prompt->input_text !!}
                                                </td>
                                                <td>{{ $prompt->category ?? '-' }}</td>
                                                <td>
                                                    <span class="badge bg-secondary text-uppercase">{{ $prompt->level ?? 'beginner' }}</span>
                                                </td>
                                                <?php
                                                    $likes = (int) ($prompt->likes_count ?? 0);
                                                    $dynamicPrice = (int) floor($likes / 100) * 10; // ₹10 per 100 likes
                                                ?>
                                                <td>{{ number_format($dynamicPrice, 2) }}</td>
                                                <td>{{ $prompt->likes_count ?? 0 }}</td>
                                                <td>{{ $prompt->created_at?->format('d M Y, h:i A') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-center mt-3">
                                {{ $prompts->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

