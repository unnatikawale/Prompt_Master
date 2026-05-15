<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\PrompterPayment;

class PrompterRazorpayController extends Controller
{
    public function index()
    {
        return view('razorpay.prompter-index');
    }

    public function payment(Request $request)
    {
        $request->validate([
            'name'   => 'required|string',
            'email'  => 'required|email',
            'phone'  => 'required',
            'amount' => 'required|numeric|min:1',
        ]);

        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        $order = $api->order->create([
            'receipt' => 'order_' . uniqid(),
            'amount'  => $request->amount * 100,
            'currency'=> 'INR',
        ]);

        PrompterPayment::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'amount'   => $request->amount,
            'order_id' => $order['id'],
            'status'   => 'pending', // Set default status as 'pending'
        ]);

        return view('razorpay.prompter-payment', [
            'orderId'     => $order['id'],
            'name'        => $request->name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'amount'      => $request->amount,
            'razorpayKey' => config('services.razorpay.key'),
        ]);
    }

    public function success(Request $request)
    {
        try {
            // Check if all required parameters are present
            if (!$request->has('razorpay_payment_id') || !$request->has('razorpay_order_id')) {
                throw new \Exception('Missing required payment parameters');
            }

            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            // Only verify signature if it's not null
            if ($request->has('razorpay_signature') && $request->razorpay_signature) {
                $attributes = [
                    'razorpay_order_id' => $request->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature
                ];

                $api->utility->verifyPaymentSignature($attributes);
            }

            // Update payment record
            $payment = PrompterPayment::where('order_id', $request->razorpay_order_id)->firstOrFail();

            $updateData = [
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'status' => 1
            ];

            if ($request->has('razorpay_signature') && $request->razorpay_signature) {
                $updateData['razorpay_signature'] = $request->razorpay_signature;
            }

            $payment->update($updateData);

            return redirect()->route('razorpay.prompterpayment')->with([
                'success' => 'Payment Successful!',
                'payment' => $payment
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Payment verification failed: ' . $e->getMessage());
            return redirect()->route('razorpay.prompterpayment')->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }
}
