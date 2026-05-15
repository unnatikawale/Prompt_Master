<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Payment;
use App\Models\User;

class RazorpayController extends Controller
{
    public function index()
    {
        return view('razorpay.index');
    }

    public function payment(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required',
            'amount' => 'required|numeric|min:1',
        ]);

        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        $order = $api->order->create([
            'receipt' => 'order_' . uniqid(),
            'amount' => $request->amount * 100,
            'currency' => 'INR',
            'payment_capture' => 1
        ]);

        $payment = Payment::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'amount' => $request->amount,
            'order_id' => $order['id'],
            'status' => 0,
            'plan_id' => $request->plan_id,
            'plan_name' => $request->plan_name,
            'billing_cycle' => $request->billing === 'recurring' ? $request->cycle : $request->duration,
            'billing_type' => $request->billing,
        ]);

        return view('razorpay.payment', [
            'orderId' => $order['id'],
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'amount' => $request->amount,
            'razorpayKey' => config('services.razorpay.key'),
        ]);
    }


    public function success(Request $request)
    {
        if (!$request->razorpay_payment_id || !$request->razorpay_order_id) {
            return back()->with('error', 'Payment failed. Please try again.');
        }

        $payment = Payment::where('order_id', $request->razorpay_order_id)->first();

        if (!$payment) {
            return back()->with('error', 'Invalid payment record.');
        }

        // Update payment record
        $payment->update([
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'status' => 1 // Mark as successful
        ]);

        // Find user by email from the payment record
        $user = User::where('email', $payment->email)->first();

        if ($user) {
            // Update user's plan information
            $planName = $payment->plan_name ?: 'Premium Plan';

            // Store as comma-separated: Name, Price
            $user->update(['plan' => $planName . ', ' . $payment->amount]);

            // Log the plan activation
            \Log::info('User plan activated via email lookup', [
                'user_id' => $user->id,
                'email' => $user->email,
                'plan' => $planName . ', ' . $payment->amount,
                'payment_id' => $payment->id
            ]);
        } else {
            \Log::warning('User not found for plan activation', [
                'email' => $payment->email,
                'payment_id' => $payment->id
            ]);
        }

        return redirect('/razorpay')->with([
            'success' => 'Payment Successful! Your plan has been activated.',
            'payment' => $payment
        ]);
    }
}