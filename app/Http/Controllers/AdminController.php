<?php

namespace App\Http\Controllers;

use App\Models\AdminDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile_number';
        
        // Get the user first
        $user = \App\Models\AdminDetail::where($loginField, $request->login)->first();

        // Check if user exists and password matches (plain text comparison)
        if ($user && $user->password === $request->password) {
            // Manually log in the user
            Auth::guard('admin')->login($user, $request->filled('remember'));
            
            // Store admin user data in session for the middleware check
            session(['admin' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]]);
            
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'login' => 'Invalid credentials. Please check your login details and try again.',
        ])->withInput($request->only('login', 'remember'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->forget('admin'); // Clear the admin session
        return redirect('/admin/login');
    }

    public function dashboard(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }
        
        $filter = $request->get('filter', 'all');
        
        // Fetch prompters based on filter
        $prompters = \App\Models\PrompterDetail::query();
        
        if ($filter !== 'all') {
            $prompters->where('status', $filter);
        }
        
        $prompters = $prompters->orderBy('created_at', 'desc')->get();
        
        return view('admin.dashboard', compact('filter', 'prompters'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:admindetails,email'],
            'mobile_number' => ['required', 'digits:10', 'unique:admindetails,mobile_number'],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:12',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,12}$/'
            ],
            'is_admin' => ['sometimes', 'in:yes,no'],
        ], [
            'mobile_number.unique' => 'This mobile number is already registered.',
            'email.unique' => 'This email is already registered.',
            'password.regex' => 'Password must be 8-12 characters long and contain at least one uppercase letter, one lowercase letter, one number, and one special character.'
        ]);

        try {
            AdminDetail::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'mobile_number' => $validated['mobile_number'],
                'password' => $validated['password'], // Store in plain text
                'is_admin' => $request->has('is_admin') ? 'yes' : 'no',
            ]);

            return back()->with('status', 'Admin registered successfully!');

        } catch (\Illuminate\Database\QueryException $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062) { // Duplicate entry error code
                return back()->withErrors(['error' => 'This mobile number or email is already registered.'])->withInput();
            }
            return back()->withErrors(['error' => 'An error occurred while registering. Please try again.'])->withInput();
        }
    }

    public function userlist()
    {
        if (!session('admin')) {
            return redirect()->route('admin.login');
        }

        $users = \App\Models\User::select(['id', 'name', 'email', 'mobile_number', 'last_activity', 'total_active_seconds'])
            ->orderBy('last_activity', 'desc')
            ->get();

        return view('admin.userlist', compact('users'));
    }
}
