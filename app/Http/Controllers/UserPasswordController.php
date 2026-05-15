<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\PrompterOtpMail; // reuse OTP mailable

class UserPasswordController extends Controller
{
    // Step 1: Show forgot password form
    public function showForgotForm()
    {
        return view('user.userforgotpassword');
    }

    // Step 1 submit: validate identifier, check presence, send OTP, go to OTP page
    public function handleForgot(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'],
        ], [
            'identifier.required' => 'Please enter your email or mobile number.',
        ]);

        $identifier = trim($data['identifier']);

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $identifier)->first();
        } else {
            $digits = preg_replace('/\D+/', '', $identifier);
            $user = User::where('mobile_number', $digits)->first();
            $identifier = $digits; // normalized for mobile path
        }

        if (!$user) {
            return back()->withErrors(['identifier' => 'Email or mobile number not registered.'])->withInput();
        }

        if (!$user->email) {
            return back()->withErrors(['identifier' => 'No email is associated with this account.']).withInput();
        }

        // Generate OTP and store in session (10 min expiry)
        $otp = random_int(100000, 999999);
        $request->session()->put('user_reset', [
            'identifier' => $identifier,
            'by' => filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile',
            'otp' => (string) $otp,
            'expires_at' => now()->addMinutes(10)->timestamp,
            'email' => $user->email,
        ]);

        // Send email
        try {
            Mail::to($user->email)->send(new PrompterOtpMail((string) $otp));
        } catch (\Throwable $e) {
            // proceed to OTP page with status
            return redirect()->route('user.otp.show')->with('status', 'We attempted to send an OTP to your email. If you do not receive it, please try again.');
        }

        return redirect()->route('user.otp.show')->with('status', 'An OTP has been sent to your registered email.');
    }

    // Step 2: Show OTP page
    public function showOtpForm(Request $request)
    {
        if (!$request->session()->get('user_reset')) {
            return redirect()->route('user.forgot.show');
        }
        return view('user.user-otp');
    }

    // Step 2 submit: verify OTP and go to reset page
    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $state = $request->session()->get('user_reset');
        if (!$state) {
            return redirect()->route('user.forgot.show');
        }

        if (now()->timestamp > ($state['expires_at'] ?? 0)) {
            $request->session()->forget('user_reset');
            return back()->withErrors(['otp' => 'OTP expired. Please request a new one.']);
        }

        if ($data['otp'] !== ($state['otp'] ?? '')) {
            return back()->withErrors(['otp' => 'Incorrect OTP.']);
        }

        $request->session()->put('user_reset_verified', true);
        return redirect()->route('user.reset.show');
    }

    // Step 3: Show reset password form
    public function showResetForm(Request $request)
    {
        if (!$request->session()->get('user_reset') || !$request->session()->get('user_reset_verified')) {
            return redirect()->route('user.forgot.show');
        }
        return view('user.user-resetpassword');
    }

    // Step 3 submit: update password in plain text and redirect to user login
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.confirmed' => 'Passwords do not match.',
        ]);

        $state = $request->session()->get('user_reset');
        $verified = $request->session()->get('user_reset_verified');
        if (!$state || !$verified) {
            return redirect()->route('user.forgot.show');
        }

        // Locate user by email or mobile
        if (filter_var($state['identifier'], FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $state['identifier'])->first();
        } else {
            $user = User::where('mobile_number', $state['identifier'])->first();
        }

        if (!$user) {
            return redirect()->route('user.forgot.show')->withErrors(['identifier' => 'We could not find your account. Please try again.']);
        }

        // Plain text per project requirement (note: insecure)
        $user->password = $request->input('password');
        $user->save();

        // Clear session state
        $request->session()->forget(['user_reset', 'user_reset_verified']);

        return redirect()->route('user.login')->with('status', 'Password has been reset. Please login with your new password.');
    }
}
