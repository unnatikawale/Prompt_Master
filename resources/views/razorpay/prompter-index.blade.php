@extends('layouts.admin2')

@section('content')
    <div class="content-user">

        {{-- Messages --}}
        @if (session('success') || session('error'))
            <div class="alert {{ session('error') ? 'alert-danger' : 'alert-success' }} alert-dismissible fade show"
                role="alert">
                <strong>{{ session('error') ? 'Error!' : 'Success!' }}</strong> {{ session('error') ?? session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Payment Details --}}
        @if (session('payment'))
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Prompter Payment Details</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Payment ID:</strong> {{ session('payment')->razorpay_payment_id }}
                    </p>
                    <p class="mb-0">
                        <strong>Amount:</strong> ₹{{ session('payment')->amount }}
                    </p>
                </div>
            </div>
        @endif

        <h2 class="h3 mb-4">Prompter Razorpay Payment Integration</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('razorpay.prompterpayment.process') }}" method="POST">
                    @csrf

                    @php
                        $user = session('prompter') ?? Auth::user();
                    @endphp

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name ?? '' }}" readonly
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email ?? '' }}" readonly
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ $user->mobile_number ?? $user->mobile ?? '' }}" readonly required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Amount (INR)</label>
                        <input type="number" name="amount" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Proceed to Prompter Pay
                    </button>
                </form>
            </div>
        </div>

    </div>
@endsection