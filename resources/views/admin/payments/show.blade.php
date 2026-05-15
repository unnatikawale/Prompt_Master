@extends('layouts.admin')

@section('content')
<div class="admin-content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Payment Details</h4>
                    <div>
                        <a href="{{ route('admin.prompter-payments.edit', $payment) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.prompter-payments.index') }}" class="btn btn-sm btn-light ms-2">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <h6>Payment Information</h6>
                                <hr>
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="40%">Payment ID:</th>
                                        <td>#{{ $payment->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Amount:</th>
                                        <td>${{ number_format($payment->amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            <span class="badge bg-{{ 
                                                $payment->status === 'completed' ? 'success' : 
                                                ($payment->status === 'pending' ? 'warning' : 'danger') 
                                            }}">
                                                {{ ucfirst($payment->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Payment Date:</th>
                                        <td>{{ $payment->payment_date ? $payment->payment_date->format('M d, Y') : 'N/A' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <h6>Prompter Information</h6>
                                <hr>
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="40%">Name:</th>
                                        <td>{{ $payment->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td>{{ $payment->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created At:</th>
                                        <td>{{ $payment->created_at->format('M d, Y h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Last Updated:</th>
                                        <td>{{ $payment->updated_at->format('M d, Y h:i A') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="d-flex justify-content-between">
                            <form action="{{ route('admin.prompter-payments.destroy', $payment) }}" 
                                  method="POST" onsubmit="return confirm('Are you sure you want to delete this payment?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Delete Payment
                                </button>
                            </form>
                            
                            <a href="{{ route('admin.prompter-payments.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
