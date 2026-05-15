<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PrompterDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\PrompterOtpMail;
use Illuminate\Support\Str;

class PrompterPasswordController extends Controller
{
    // Show the forgot password form
    public function showForgotForm(Request $request)
    {
        return view('prompter.forgotpassword');
    }

    // Handle identifier submission and send OTP if eligible
    public function handleForgot(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'], // email or mobile
        ], [
            'identifier.required' => 'Please enter your email or mobile number.',
        ]);

        $identifier = trim($data['identifier']);

        // Find prompter by email or mobile (digits only for mobile)
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $prompter = PrompterDetail::where('email', $identifier)->first();
        } else {
            $digits = preg_replace('/\D+/', '', $identifier);
            $prompter = PrompterDetail::where('mobile_number', $digits)->first();
            $identifier = $digits; // normalized
        }

        if (!$prompter) {
            return back()->withErrors(['identifier' => 'Email or mobile number does not exist.'])->withInput();
        }

        // Check criteria
        $criteriaRaw = $prompter->criteria; // can be null, 'approved', 'accepted', 'rejected', etc.
        if (is_null($criteriaRaw)) {
            return back()->withErrors(['identifier' => 'Your request is pending.'])->withInput();
        }
        $criteria = strtolower(trim((string) $criteriaRaw));
        $approvedValues = ['approved', 'accepted', 'accept', 'active', '1', 'true', 'yes'];
        $rejectedValues = ['rejected', 'reject', 'denied', 'blocked'];

        if (in_array($criteria, $rejectedValues, true)) {
            return back()->withErrors(['identifier' => 'Your request is rejected.'])->withInput();
        }
        if (!in_array($criteria, $approvedValues, true)) {
            return back()->withErrors(['identifier' => 'Account status not eligible for password reset.'])->withInput();
        }

        // Generate a 6-digit OTP and store in session (with expiry 10 minutes)
        $otp = random_int(100000, 999999);
        $request->session()->put('prompter_reset', [
            'identifier' => $identifier,
            'by' => filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile',
            'otp' => (string) $otp,
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        // Send OTP via email (requires email on file)
        $toEmail = $prompter->email;
        if (!$toEmail) {
            return back()->withErrors(['identifier' => 'No email is associated with this account. Please contact support.'])->withInput();
        }

        try {
            Mail::to($toEmail)->send(new PrompterOtpMail((string) $otp));
        } catch (\Throwable $e) {
            // If mail fails, still show the OTP step but inform the user
            return back()
                ->with('status', 'We attempted to send an OTP to your email. If you do not receive it, please try again shortly.')
                ->with('otp_sent', true);
        }

        return back()->with('status', 'An OTP has been sent to your registered email.')->with('otp_sent', true);
    }

    // Verify OTP and redirect to reset form
    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Please enter the OTP.',
        ]);

        $state = $request->session()->get('prompter_reset');
        if (!$state) {
            return back()->withErrors(['otp' => 'Session expired. Please request a new OTP.']);
        }

        if (now()->timestamp > ($state['expires_at'] ?? 0)) {
            $request->session()->forget('prompter_reset');
            return back()->withErrors(['otp' => 'OTP expired. Please request a new one.']);
        }

        if ($data['otp'] !== ($state['otp'] ?? '')) {
            return back()->withErrors(['otp' => 'Incorrect OTP.']);
        }

        // Mark OTP as verified and proceed to reset
        $request->session()->put('prompter_reset_verified', true);
        return redirect()->route('prompter.reset.show');
    }

    // Show the reset password form
    public function showResetForm(Request $request)
    {
        $state = $request->session()->get('prompter_reset');
        $verified = $request->session()->get('prompter_reset_verified');
        if (!$state || !$verified) {
            return redirect()->route('prompter.forgot.show')->withErrors(['identifier' => 'Please complete verification first.']);
        }
        return view('prompter.resetpassword');
    }

    // Handle reset password submission
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Please enter a new password.',
            'password.confirmed' => 'Passwords do not match.',
        ]);

        $state = $request->session()->get('prompter_reset');
        $verified = $request->session()->get('prompter_reset_verified');
        if (!$state || !$verified) {
            return redirect()->route('prompter.forgot.show')->withErrors(['identifier' => 'Please complete verification first.']);
        }

        // Locate prompter again by email or mobile
        if (filter_var($state['identifier'], FILTER_VALIDATE_EMAIL)) {
            $prompter = PrompterDetail::where('email', $state['identifier'])->first();
        } else {
            $prompter = PrompterDetail::where('mobile_number', $state['identifier'])->first();
        }

        if (!$prompter) {
            return redirect()->route('prompter.forgot.show')->withErrors(['identifier' => 'We could not find your account. Please try again.']);
        }

        // WARNING: Storing passwords in plain text is insecure. Proceeding per explicit request.
        $prompter->password = $request->input('password');
        $prompter->save();

        // Clear session state and redirect to login
        $request->session()->forget(['prompter_reset', 'prompter_reset_verified']);

        return redirect()->route('login')->with('status', 'Password has been reset. Please login with your new password.');
    }
}
