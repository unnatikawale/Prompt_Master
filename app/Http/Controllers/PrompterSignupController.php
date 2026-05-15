<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\PrompterDetail;

class PrompterSignupController extends Controller
{
    /**
     * Display the prompter signup form.
     */
    public function showForm()
    {
        return view('prompter.promptersignup');
    }

    /**
     * Handle the prompter registration submission.
     */
    public function register(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'name' => ['required', 'string', 'regex:/^[A-Za-z ]{2,}$/'],
            'email' => ['required', 'email', 'unique:prompter_details,email'],
            'mobile_number' => ['required', 'digits:10', 'unique:prompter_details,mobile_number'],
            'prompt_experience' => ['required', 'string'],
            'prompt_content' => ['required', 'string'],
            'bank_name' => ['required', 'string', 'regex:/^[A-Za-z ]{2,}$/'],
            'bank_code_ifsc' => ['required', 'regex:/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z0-9]{1,11}$/'],
            'recipient_name' => ['required', 'string', 'regex:/^[A-Za-z ]{2,}$/'],
            'account_number' => ['required', 'digits:16'],
            'upi_id' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z0-9._-]{2,}@[A-Za-z0-9]{2,}$/'
            ],
            'paypal_id' => [
                'required',
                'string',
                'max:191',
                // either 10-digit mobile OR email
                'regex:/^(?:[0-9]{10}|[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,})$/'
            ],
        ], [
            'name.required' => 'Please enter your name.',
            'name.regex' => 'Enter a valid name (letters and spaces only).',
            'email.unique' => 'This email is already registered.',
            'mobile_number.unique' => 'This mobile number is already registered.',
            'upi_id.regex' => 'Enter a valid UPI ID like 9854856587@ybl or yourname@bank.',
            'paypal_id.regex' => 'Enter a valid PayPal email or a 10-digit mobile number.',
        ]);

        // Persist to database
        $detail = new PrompterDetail();
        $detail->name = $validated['name'];
        $detail->email = $validated['email'];
        $detail->mobile_number = $validated['mobile_number'];
        // Do not set password; it will remain NULL as per requirements
        $detail->prompt_experience = $validated['prompt_experience'];
        $detail->prompt_content = $validated['prompt_content'];
        $detail->bank_name = $validated['bank_name'];
        $detail->bank_code_ifsc = $validated['bank_code_ifsc'];
        $detail->recipient_name = $validated['recipient_name'];
        $detail->account_number = $validated['account_number'];
        $detail->upi_id = $validated['upi_id'];
        $detail->paypal_id = $validated['paypal_id'];
        $detail->save();

        return redirect()->route('prompter.register.form')
            ->with('status', 'Registration successful!');
    }
}
