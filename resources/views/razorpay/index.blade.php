@extends('layouts.app')

@section('content')
    <div class="container py-4 main-content">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('payment'))
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Payment Details</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Payment ID:</strong> {{ session('payment')->razorpay_payment_id }}</p>
                    <p class="mb-0"><strong>Amount:</strong> ₹{{ session('payment')->amount }}</p>
                </div>
            </div>
        @endif

        <h2 class="h3 mb-4">Razorpay Payment Integration</h2>
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('razorpay.payment') }}" method="POST">
                    @csrf
                    <!-- Carry selected plan metadata -->
                    <input type="hidden" name="plan_id" value="{{ request('plan_id') }}">
                    <input type="hidden" name="plan_name" value="{{ request('plan_name') }}">
                    <input type="hidden" name="billing" value="{{ request('billing') }}">
                    <input type="hidden" name="cycle" value="{{ request('cycle') }}">
                    <input type="hidden" name="duration" value="{{ request('duration') }}">
                    @php
                        $sessionUser = session('user');
                        $authUser = auth()->user();

                        // session('user') is an array, Auth::user() is an object
                        $name = $sessionUser['name'] ?? $authUser->name ?? '';
                        $email = $sessionUser['email'] ?? $authUser->email ?? '';
                        $phone = $sessionUser['mobile_number'] ?? $authUser->mobile_number ?? $authUser->mobile ?? '';
                    @endphp

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input id="name" type="text" name="name" class="form-control"
                            value="{{ $name }}" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input id="email" type="email" name="email" class="form-control"
                            value="{{ $email }}" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input id="phone" type="text" name="phone" class="form-control"
                            value="{{ $phone }}" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount (INR)</label>
                        <input type="number" name="amount" class="form-control" value="{{ request('amount') }}" readonly
                            required>
                    </div>

                    <button type="submit" class="btn btn-primary">Proceed to Pay</button>
                </form>
            </div>
        </div>
    </div>
@endsection