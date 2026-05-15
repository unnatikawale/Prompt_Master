<?php

namespace App\Http\Controllers;

use App\Models\PrompterDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class PrompterLoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('prompter.prompterlogin');
    }

    /**
     * Handle login with email or mobile number + password.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'identifier' => ['required', 'string'], // email or mobile
            'password' => ['required', 'string'],
        ], [
            'identifier.required' => 'Please enter your email or mobile number.',
        ]);

        $identifier = $credentials['identifier'];
        $password = $credentials['password'];

        // Determine if identifier is email or mobile number
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = PrompterDetail::where('email', $identifier)->first();
        } else {
            // Normalize: keep only digits for mobile check
            $digits = preg_replace('/\D+/', '', $identifier);
            $user = PrompterDetail::where('mobile_number', $digits)->first();
        }

        // Support both hashed and plain-text passwords (plain-text per explicit request)
        $isValid = false;
        if ($user) {
            $stored = (string) $user->password;
            // Detect common hash prefixes to avoid calling Hash::check on plain text
            $looksHashed = is_string($stored) && (
                str_starts_with($stored, '$2y$') || // bcrypt
                str_starts_with($stored, '$2a$') || // bcrypt variant
                str_starts_with($stored, '$argon2') // argon2 family
            );

            if ($looksHashed) {
                $isValid = Hash::check($password, $stored);
            } else {
                $isValid = hash_equals($stored, (string) $password);
            }
        }

        if (!$user || !$isValid) {
            return back()
                ->withErrors(['login' => 'Invalid credentials. Please check your email/mobile and password.'])
                ->withInput($request->only('identifier'));
        }

        // Persist logged-in prompter to session so views (like sidebar) can access name/email
        // This mirrors how the admin sidebar reads from session('admin').
        session()->put('prompter', $user);

        // Redirect to the Apply Prompt page for prompters.
        return redirect()->route('prompter.prompt.create')
            ->with('status', 'Welcome back!');
    }
}
