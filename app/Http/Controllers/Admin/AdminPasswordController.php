<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminDetail;
use App\Rules\EmailOrPhone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use App\Mail\AdminPasswordResetOtp;

class AdminPasswordController extends Controller
{
    // Show forgot password form
    public function showForgotForm()
    {
        return view('admin.auth.forgot-password');
    }

    // Handle forgot password form submission
    public function handleForgot(Request $request)
    {
        $request->validate([
            'email' => ['required', new EmailOrPhone()],
        ]);

        $admin = AdminDetail::where('email', $request->email)
            ->orWhere('mobile_number', $request->email)
            ->first();

        if (!$admin) {
            return back()->with('error', 'No account found with this email/mobile number.');
        }

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Store OTP in session
        Session::put('admin_password_reset', [
            'admin_id' => $admin->id,
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(30),
        ]);

        // Send OTP to email
        try {
            Mail::to($admin->email)->send(new AdminPasswordResetOtp($otp));
            return redirect()->route('admin.password.verify')->with('success', 'We have sent an OTP to your registered email.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send OTP. Please try again.');
        }
    }

    // Show OTP verification form
    public function showVerifyForm()
    {
        if (!Session::has('admin_password_reset')) {
            return redirect()->route('admin.password.request');
        }
        
        return view('admin.auth.verify-otp');
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $resetData = Session::get('admin_password_reset');

        if (!$resetData || $resetData['otp'] !== $request->otp) {
            return back()->with('error', 'Invalid OTP. Please try again.');
        }

        if (now()->gt($resetData['otp_expires_at'])) {
            Session::forget('admin_password_reset');
            return redirect()->route('admin.password.request')->with('error', 'OTP has expired. Please request a new one.');
        }

        // Mark OTP as verified
        Session::put('admin_password_reset.verified', true);
        
        return redirect()->route('admin.password.reset');
    }

    // Show reset password form
    public function showResetForm()
    {
        $resetData = Session::get('admin_password_reset');
        
        if (!$resetData || !isset($resetData['verified'])) {
            return redirect()->route('admin.password.request');
        }

        return view('admin.auth.reset-password');
    }

    // Handle password reset
    public function resetPassword(Request $request)
    {
        $resetData = Session::get('admin_password_reset');
        
        if (!$resetData || !isset($resetData['verified'])) {
            return redirect()->route('admin.password.request');
        }

        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        // Update password (storing as plain text as requested)
        $admin = AdminDetail::find($resetData['admin_id']);
        $admin->password = $request->password; // Storing as plain text
        $admin->save();

        // Clear the session
        Session::forget('admin_password_reset');

        return redirect()->route('admin.login')
            ->with('success', 'Your password has been reset successfully. Please login with your new password.');
    }
}
