@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Main Content -->
        <div class="col main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">User Profile</h1>
            </div>

            <div class="row">
                <!-- Profile Photo Section -->
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="profile-photo mb-3">
                                <div class="profile-img-circle" style="background-color: #007bff; color: white; width: 120px; height: 120px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; font-size: 40px; font-weight: bold; background-size: cover; background-position: center;">
                                    @if(isset($user['image']) && $user['image'])
                                        <img src="{{ asset('storage/' . $user['image']) }}" alt="Profile Photo" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                                    @else
                                        {{ substr($user['name'] ?? 'U', 0, 1) }}
                                    @endif
                                </div>
                                <p class="mb-2">Profile Photo</p>
                                <form id="photoForm" method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="file" id="photoInput" name="image" style="display: none;" accept="image/*">
                                    <input type="hidden" id="removeImageInput" name="remove_image" value="0">
                                    <button type="button" class="btn btn-outline-primary btn-sm me-2" onclick="document.getElementById('photoInput').click();">Change Photo</button>
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="handleRemovePhoto()">Remove Photo</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Details -->
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Profile Information</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('user.profile.update') }}">
                                @csrf
                                @method('PUT')

                                @if(session('status'))
                                    <div class="alert alert-success">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="name" name="name" value="{{ $user['name'] ?? '' }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="mobile_number" class="form-label">Mobile Number</label>
                                        <input type="text" class="form-control" id="mobile_number" name="mobile_number" value="{{ $user['mobile_number'] ?? '' }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ $user['email'] ?? '' }}" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </form>
                        </div>
                    </div>

                    <!-- My Plans Section -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">My Plans</h5>
                        </div>
                        <div class="card-body">
                            @if(!empty($purchasedPlan))
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <div class="fw-bold">{{ $purchasedPlan['name'] ?? 'Plan' }}</div>
                                        <div class="text-muted small">Active plan</div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="h5 mb-0">${{ number_format($purchasedPlan['price'] ?? 0, 2) }}</div>
                                        <div class="text-muted small">per selected billing</div>
                                    </div>
                                    <div class="col-md-5">
                                        @if(!empty($purchasedPlan['features']))
                                            <ul class="mb-0">
                                                @foreach($purchasedPlan['features'] as $feature)
                                                    <li>{{ $feature }}</li>
                                                @endforeach
                                            </ul>
                                        @elseif(!empty($purchasedPlan['description']))
                                            <div class="text-muted">{{ $purchasedPlan['description'] }}</div>
                                        @else
                                            <div class="text-muted">No details available for this plan.</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('user.plans') }}" class="btn btn-sm btn-outline-primary">Manage / Upgrade</a>
                                </div>
                            @else
                                <p class="mb-3">You haven't purchased a plan yet.</p>
                                <a href="{{ route('user.plans') }}" class="btn btn-sm btn-primary">Browse Plans</a>
                            @endif
                        </div>
                    </div>

                    <!-- Prompts Used Section -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Prompts Used</h5>
                        </div>
                        <div class="card-body">
                            @if($appliedPrompts->isEmpty())
                                <p>No prompts used yet.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Prompt ID</th>
                                                <th>Date Applied</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($appliedPrompts as $prompt)
                                                <tr>
                                                    <td>{{ $prompt->id }}</td>
                                                    <td>{{ $prompt->created_at->format('Y-m-d H:i') }}</td>
                                                    <td>{{ $prompt->status ?? 'Applied' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('photoInput').addEventListener('change', function(event) {
        // Handle file selection (e.g., preview image)
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.querySelector('.profile-img-circle');
                img.style.backgroundImage = `url(${e.target.result})`;
                img.style.backgroundSize = 'cover';
                img.innerHTML = '';
            };
            reader.readAsDataURL(file);

            // Auto-submit the form to upload the image
            document.getElementById('removeImageInput').value = '0';
            document.getElementById('photoForm').submit();
        }
    });

    function handleRemovePhoto() {
        // Clear preview and submit remove request
        const img = document.querySelector('.profile-img-circle');
        img.style.backgroundImage = '';
        img.innerHTML = `{{ substr($user['name'] ?? 'U', 0, 1) }}`;
        const removeInput = document.getElementById('removeImageInput');
        removeInput.value = '1';
        document.getElementById('photoForm').submit();
    }
</script>
@endsection
