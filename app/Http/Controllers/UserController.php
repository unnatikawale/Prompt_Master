<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Plan;
use App\Models\PromptUsed;
use App\Models\AiPrompt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:userdetails,email'],
            'mobile_number' => ['required', 'digits:10', 'unique:userdetails,mobile_number'],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:12',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,12}$/'
            ],
        ], [
            'mobile_number.unique' => 'This mobile number is already registered.',
            'email.unique' => 'This email is already registered.',
            'password.regex' => 'Password must be 8-12 characters long and contain at least one uppercase letter, one lowercase letter, one number, and one special character.'
        ]);

        try {
            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'mobile_number' => $validated['mobile_number'],
                'password' => $validated['password'], // Store in plain text
            ]);

            return back()->with('status', 'User registered successfully!');

        } catch (\Illuminate\Database\QueryException $e) {
            $errorCode = $e->errorInfo[1];
            if ($errorCode == 1062) { // Duplicate entry error code
                return back()->withErrors(['error' => 'This mobile number or email is already registered.'])->withInput();
            }
            return back()->withErrors(['error' => 'An error occurred while registering. Please try again.'])->withInput();
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'mobile_number';

        $user = User::where($loginField, $request->login)->first();

        if ($user && $user->password === $request->password) {
            // Update last_activity on login and reset counter for new session
            $user->last_activity = now();
            $user->total_active_seconds = 0;
            $user->save();

            $request->session()->regenerate();

            $request->session()->put('user', [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'mobile_number' => $user->mobile_number,
                'image' => $user->image,
            ]);

            \Log::info('User logged in', ['user_id' => $user->id]);

            if ($request->ajax()) {
                return response()->json([
                    'redirect' => route('user.dashboard')
                ]);
            }

            return redirect()->route('user.dashboard');
        }

        return back()
            ->withErrors(['login' => 'Invalid credentials'])
            ->withInput($request->only('login'));
    }



    public function dashboard()
    {
        if (!session('user')) {
            return redirect()->route('user.login');
        }

        // Get paginated prompts from the database
        $prompts = \App\Models\AiPrompt::paginate(9); // Show 9 items per page
        $categories = \App\Models\AiPrompt::distinct()->pluck('category')->filter();

        // Determine current user's plan price from userdetails.plan and/or plans table
        $sessionUser = session('user');
        $userPlanPrice = 0.0;
        try {
            $userModel = User::find($sessionUser['id'] ?? null);
            if ($userModel && \Schema::hasColumn($userModel->getTable(), 'plan')) {
                $storedPlan = (string) ($userModel->plan ?? '');
                if (!empty($storedPlan)) {
                    // Try to parse a price from formats like "Pro, 4000" or "Pro - 4000"
                    if (preg_match('/(?:,|\-)\s*([0-9]+(?:\.[0-9]+)?)/', $storedPlan, $m)) {
                        $userPlanPrice = (float) $m[1];
                    } else {
                        // Fallback: match plan name exactly from the left-most segment or entire string
                        $possibleName = trim(preg_split('/(?:,|\-)/', $storedPlan)[0] ?? $storedPlan);
                        $planRow = Plan::where('name', $possibleName)->where('is_active', true)->first();
                        if ($planRow) {
                            $userPlanPrice = (float) $planRow->price;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Silently ignore and treat as no plan
            \Log::warning('Failed determining user plan price', [
                'user_id' => $sessionUser['id'] ?? null,
                'error' => $e->getMessage(),
            ]);
            $userPlanPrice = 0.0;
        }

        return view('user.userdashboard', [
            'prompts' => $prompts,
            'categories' => $categories,
            'user' => $sessionUser,
            'userPlanPrice' => $userPlanPrice,
        ]);
    }

    public function logout(Request $request)
    {
        // Remove user from session
        $request->session()->forget('user');
        $request->session()->save(); // Ensure session is saved immediately

        return redirect()->route('login', ['tab' => 'user']);
    }


    public function plans()
    {
        if (!session('user')) {
            return redirect()->route('user.login');
        }

        $plans = Plan::where('is_active', true)
            ->orderBy('price')
            ->get();

        return view('user.subscription', [
            'plans' => $plans,
            'user' => session('user'),
        ]);
    }

    /**
     * Show the logged-in user's profile page.
     */
    public function profile()
    {
        if (!session('user')) {
            return redirect()->route('user.login');
        }

        $sessionUser = session('user');
        $plans = Plan::where('is_active', true)->orderBy('price')->get();

        // Determine the purchased plan from userdetails.plan (e.g., "Pro - 4000")
        $purchasedPlan = null;
        try {
            $userModel = User::find($sessionUser['id'] ?? null);
            if ($userModel && \Schema::hasColumn($userModel->getTable(), 'plan')) {
                $storedPlan = (string) ($userModel->plan ?? '');
                if (!empty($storedPlan)) {
                    $planName = trim(preg_split('/(?:,|\-)/', $storedPlan)[0] ?? $storedPlan);
                    $planName = trim($planName);

                    // Try parse trailing price like ", 4000" or "- 4000"
                    $parsedPrice = null;
                    if (preg_match('/(?:,|\-)\s*([0-9]+(?:\.[0-9]+)?)/', $storedPlan, $m)) {
                        $parsedPrice = (float) $m[1];
                    }

                    // Try to enrich with Plan row if available
                    $planRow = Plan::where('name', $planName)->where('is_active', true)->first();

                    $purchasedPlan = [
                        'name' => $planName,
                        'price' => $parsedPrice !== null ? $parsedPrice : ($planRow ? (float) $planRow->price : null),
                        'description' => $planRow->description ?? null,
                        'features' => is_array($planRow->features ?? null) ? $planRow->features : null,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Ignore parsing errors; treat as no purchased plan
            \Log::warning('Failed parsing purchased plan for profile', [
                'user_id' => $sessionUser['id'] ?? null,
                'error' => $e->getMessage(),
            ]);
            $purchasedPlan = null;
        }

        $appliedPrompts = PromptUsed::where('user_id', $sessionUser['id'])
            ->orderByDesc('created_at')
            ->get();

        return view('user.userprofile', [
            'user' => $sessionUser,
            'plans' => $plans,
            'purchasedPlan' => $purchasedPlan,
            'appliedPrompts' => $appliedPrompts,
        ]);
    }

    /**
     * Update the logged-in user's profile details and optional photo.
     */
    public function updateProfile(Request $request)
    {
        if (!session('user')) {
            return redirect()->route('user.login');
        }

        $sessionUser = session('user');
        $user = User::find($sessionUser['id']);
        if (!$user) {
            return redirect()->route('user.login');
        }

        // Determine if this is an image-only request (from the small photo form)
        $isImageOnly = (
            ($request->hasFile('image') || $request->has('remove_image'))
            && !$request->has('name')
            && !$request->has('mobile_number')
            && !$request->has('email')
        );

        if ($isImageOnly) {
            // Validate only image-related fields
            $validated = $request->validate([
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'remove_image' => ['nullable', 'in:0,1'],
            ]);
        } else {
            // Full profile update validation
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'mobile_number' => [
                    'required',
                    'digits:10',
                    Rule::unique('userdetails', 'mobile_number')->ignore($user->id, 'id'),
                ],
                'email' => [
                    'required',
                    'email',
                    Rule::unique('userdetails', 'email')->ignore($user->id, 'id'),
                ],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'remove_image' => ['nullable', 'in:0,1']
            ]);
        }

        // Update basic fields only if provided in the request (avoid overriding on image-only)
        if (array_key_exists('name', $validated)) {
            $user->name = $validated['name'];
        }
        if (array_key_exists('mobile_number', $validated)) {
            $user->mobile_number = $validated['mobile_number'];
        }
        if (array_key_exists('email', $validated)) {
            $user->email = $validated['email'];
        }

        // Handle image upload/removal if the column exists
        $hasImageColumn = \Schema::hasColumn($user->getTable(), 'image');
        if ($hasImageColumn) {
            if (($validated['remove_image'] ?? '0') === '1') {
                if (!empty($user->image)) {
                    // Best-effort delete; ignore failures
                    try {
                        Storage::disk('public')->delete($user->image);
                    } catch (\Throwable $e) { /* ignore */
                    }

                }
                $user->image = null;
            } elseif ($request->hasFile('image')) {
                // Store new image
                $path = $request->file('image')->store('user-images', 'public');
                $user->image = $path;
            }
        }

        $user->save();

        // Refresh session user data
        $newSessionUser = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'mobile_number' => $user->mobile_number,
        ];
        if ($hasImageColumn) {
            $newSessionUser['image'] = $user->image;
        }
        $request->session()->put('user', array_merge($sessionUser, $newSessionUser));

        return back()->with('status', 'Profile updated successfully.');
    }

    /**
     * Track when a user uses a prompt
     */
    public function myPrompts()
    {
        if (!session('user')) {
            return redirect()->route('user.login');
        }

        $userId = session('user')['id'];

        // Get all prompts used by the current user with pagination
        $usedPrompts = PromptUsed::with('prompt')
            ->where('user_id', $userId)
            ->orderBy('used_at', 'desc')
            ->paginate(10);

        return view('user.prompts.used', [
            'usedPrompts' => $usedPrompts,
            'user' => session('user')
        ]);
    }

    /**
     * Show details for a specific plan. For now, redirect to plans list.
     */
    public function showPlan($id)
    {
        if (!session('user')) {
            return redirect()->route('user.login');
        }

        // If in the future you add a dedicated plan view, you can fetch and pass it.
        // $plan = Plan::where('is_active', true)->findOrFail($id);
        return redirect()->route('user.plans');
    }

    /**
     * Purchased plans placeholder - redirect to plans for now.
     */
    public function purchasedPlans()
    {
        if (!session('user')) {
            return redirect()->route('user.login');
        }
        $userId = session('user')['id'];

        // Fetch only prompts with a price greater than 0 (i.e., purchased/paid prompts)
        $purchasedPrompts = PromptUsed::with('prompt')
            ->where('user_id', $userId)
            ->where('price', '>', 0)
            ->orderByDesc('used_at')
            ->paginate(10);

        return view('user.userpromptspurchased', [
            'user' => session('user'),
            'purchasedPrompts' => $purchasedPrompts,
        ]);
    }

    /**
     * Used plans placeholder - reuse myPrompts listing.
     */
    public function usedPlans()
    {
        if (!session('user')) {
            return redirect()->route('user.login');
        }
        return redirect()->route('user.prompts.used');
    }

    /**
     * Handle purchasing a plan: persist the selected plan price into userdetails.plan
     */
    public function purchasePlan(Request $request)
    {
        if (!session('user')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
            // accept provided price for now; in real payment, compute server-side
            'price' => ['required', 'numeric', 'min:0'],
            'billing' => ['nullable', 'in:monthly,yearly,one-time'],
            'payment_method' => ['nullable', 'in:card,upi'],
        ]);

        $plan = Plan::find($validated['plan_id']);
        if (!$plan || !$plan->is_active) {
            return response()->json(['success' => false, 'message' => 'Plan not available'], 422);
        }

        // In a real integration, you'd verify the charge. Here we simulate success and persist price.
        $priceToStore = (string) $validated['price'];

        $sessionUser = session('user');
        $user = User::find($sessionUser['id']);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        // Ensure the column exists to avoid runtime errors in environments without migration
        if (!\Schema::hasColumn($user->getTable(), 'plan')) {
            return response()->json(['success' => false, 'message' => "Column 'plan' not found on user table"], 500);
        }

        // Save both plan name and price in a single string column (e.g., "Pro, 4000")
        $user->plan = $plan->name . ', ' . $priceToStore;
        $user->save();

        // Update session snapshot
        $request->session()->put('user', array_merge($sessionUser, ['name' => $user->name, 'email' => $user->email]));

        return response()->json([
            'success' => true,
            'message' => 'Payment successful. Plan activated.',
            'stored_value' => $user->plan,
        ]);
    }

    public function usePrompt(Request $request)
    {
        \DB::beginTransaction();

        try {
            $request->validate([
                'prompt_id' => 'required|exists:ai_prompts,id',
            ]);

            $user = $request->session()->get('user');

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated. Please log in again.',
                ], 401);
            }

            $prompt = AiPrompt::findOrFail($request->prompt_id);

            // Log the attempt to record prompt usage
            \Log::info('Recording prompt usage', [
                'user_id' => $user['id'],
                'prompt_id' => $prompt->id,
                'ip' => $request->ip()
            ]);

            // Prepare prompt data
            $promptData = [
                'user_id' => $user['id'],
                'prompt_id' => $prompt->id,
                'input_text' => $prompt->input_text ?? '',
                'output_text' => $prompt->output_text ?? '',
                'output_image' => $prompt->output_image ?? null,
                'category' => $prompt->category ?? 'default',
                'level' => $prompt->level ?? 'beginner',
                'price' => $prompt->price ?? 0,
                'used_at' => now(),
                'ip_address' => $request->ip() ?? null,
                'user_agent' => $request->userAgent() ?? null,
                'created_at' => now(),
                'updated_at' => now()
            ];

            // Debug log the data being inserted
            \Log::info('Attempting to insert prompt usage:', $promptData);

            // Manually insert the record
            $promptUsedId = \DB::table('prompt_used')->insertGetId($promptData);

            if (!$promptUsedId) {
                throw new \Exception('Failed to insert prompt usage record');
            }

            // Get the inserted record
            $promptUsed = PromptUsed::find($promptUsedId);

            // Log successful recording
            \Log::info('Prompt usage recorded successfully', [
                'usage_id' => $promptUsed->id,
                'user_id' => $user['id'],
                'prompt_id' => $prompt->id
            ]);

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Prompt usage recorded successfully',
                'prompt' => [
                    'input' => $prompt->input_text,
                    'output' => $prompt->output_text,
                    'image' => $prompt->output_image ? asset('storage/' . $prompt->output_image) : null
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Log validation errors
            \Log::error('Validation error in usePrompt: ' . $e->getMessage(), [
                'errors' => $e->errors(),
                'input' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            // Log the full exception for debugging
            \Log::error('Error in usePrompt: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while recording prompt usage. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}