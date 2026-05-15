<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PrompterDashboardController;
use App\Http\Controllers\PrompterPromptController;



// User routes
Route::middleware(['web'])->group(function () {
    Route::post('/prompts/use', [App\Http\Controllers\UserController::class, 'usePrompt'])->name('prompts.use');
});

//Lokesh routes start

//Home Page routes
use App\Http\Controllers\HomeController;
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/library', [HomeController::class, 'library'])->name('library');
Route::get('/learn', [HomeController::class, 'learn'])->name('learn');
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Unified Signup Page (tabs for Prompter and User)
Route::get('/signup', function () {
    return view('auth.signup');
})->name('signup');

// Unified Login Page (tabs for Prompter and User)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Prompter Signup Routes
use App\Http\Controllers\PrompterSignupController;
Route::get('/prompter/register', [App\Http\Controllers\PrompterSignupController::class, 'showForm'])
    ->name('prompter.register.form');

Route::post('/prompter/register', [App\Http\Controllers\PrompterSignupController::class, 'register'])
    ->name('prompter.register');

use App\Http\Controllers\PrompterLoginController;
// Prompter Login Routes
Route::get('/prompter/login', [App\Http\Controllers\PrompterLoginController::class, 'showLoginForm'])
    ->name('prompter.login');

Route::post('/prompter/login', [App\Http\Controllers\PrompterLoginController::class, 'login'])
    ->name('prompter.login.submit');

// Prompter Logout Route
Route::post('/prompter/logout', function (Request $request) {
    // Get the prompter from session before clearing it
    $prompter = $request->session()->get('prompter');
    
    if ($prompter && isset($prompter['id'])) {
        $user = \App\Models\User::find($prompter['id']);
        
        if ($user) {
            // Calculate the active time since last activity
            $now = now();
            if ($user->last_activity) {
                $lastActivity = $user->last_activity;
                if (!($lastActivity instanceof \Carbon\Carbon)) {
                    $lastActivity = \Carbon\Carbon::parse($lastActivity);
                }
                
                $diffInSeconds = $now->diffInSeconds($lastActivity, true);
                
                // Only count if the last activity was within 5 minutes (300 seconds)
                if ($diffInSeconds <= 300) {
                    $user->total_active_seconds += $diffInSeconds;
                    // Update last activity to now to prevent double counting
                    $user->last_activity = $now;
                    $user->save();
                }
            }
        }
    }
    
    // Clear the session and redirect
    $request->session()->forget('prompter');
    return redirect()->route('login', ['tab' => 'prompter']);
})->name('prompter.logout');


// Prompter Dashboard
Route::get('/prompterdashboard', [PrompterDashboardController::class, 'index'])->name('prompterdashboard');

// Prompter Prompt Apply
Route::get('/prompter/prompt/apply', [PrompterPromptController::class, 'create'])->name('prompter.prompt.create');
Route::post('/prompter/prompt/apply', [PrompterPromptController::class, 'store'])->name('prompter.prompt.store');


// Prompter Forgot Password Flow
use App\Http\Controllers\PrompterPasswordController;
Route::get('/prompter/forgotpassword', [PrompterPasswordController::class, 'showForgotForm'])->name('prompter.forgot.show');
Route::post('/prompter/forgotpassword', [PrompterPasswordController::class, 'handleForgot'])->name('prompter.forgot.submit');
Route::post('/prompter/forgotpassword/verify-otp', [PrompterPasswordController::class, 'verifyOtp'])->name('prompter.forgot.verify');
Route::get('/prompter/resetpassword', [PrompterPasswordController::class, 'showResetForm'])->name('prompter.reset.show');
Route::post('/prompter/resetpassword', [PrompterPasswordController::class, 'resetPassword'])->name('prompter.reset.submit');


// User Forgot Password Flow
use App\Http\Controllers\UserPasswordController;
Route::get('/user/forgotpassword', [UserPasswordController::class, 'showForgotForm'])->name('user.forgot.show');
Route::post('/user/forgotpassword', [UserPasswordController::class, 'handleForgot'])->name('user.forgot.submit');
Route::get('/user/otp', [UserPasswordController::class, 'showOtpForm'])->name('user.otp.show');
Route::post('/user/otp', [UserPasswordController::class, 'verifyOtp'])->name('user.otp.verify');
Route::get('/user/resetpassword', [UserPasswordController::class, 'showResetForm'])->name('user.reset.show');
Route::post('/user/resetpassword', [UserPasswordController::class, 'resetPassword'])->name('user.reset.submit');

// Prompter: My Prompts Listing
Route::get('/prompter/prompts', [PrompterPromptController::class, 'myPrompts'])->name('prompter.prompts.mine');

use App\Http\Controllers\PrompterEarningController;
// Prompter: Earning page (list of own prompts)
Route::get('/prompter/earning', [PrompterEarningController::class, 'index'])->name('prompter.earning');

use App\Http\Controllers\RazorpayController;

Route::get('/razorpay', [RazorpayController::class, 'index']);
Route::post('/razorpay/payment', [RazorpayController::class, 'payment'])->name('razorpay.payment');
Route::post('/razorpay/success', [RazorpayController::class, 'success'])->name('razorpay.success');

//Lokesh routes end



//Unnati routes start

use App\Http\Controllers\UserController;
// User Signup Routes
Route::get('/user/register', function () {
    return view('user.usersignup');
})->name('user.register.form');

Route::post('/user/register', [UserController::class, 'register'])->name('user.register');

// Admin Signup Routes
Route::get('/adminsignup', function () {
    return view('admin.adminsignup');
})->name('admin.register.form');

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

// Admin Login Routes
// Admin dashboard route is now handled by PrompterDetailController
Route::get('/admin/dashboard', [App\Http\Controllers\Admin\PrompterDetailController::class, 'index'])->name('admin.dashboard');

// Admin User List Route
Route::get('/admin/userlist', [AdminUserController::class, 'index'])->name('admin.userlist');

// Prompter Approval Routes
Route::post('/admin/prompter/{id}/approve', [App\Http\Controllers\Admin\PrompterDetailController::class, 'approve'])->name('admin.prompter.approve');
Route::post('/admin/prompter/{id}/reject', [App\Http\Controllers\Admin\PrompterDetailController::class, 'reject'])->name('admin.prompter.reject');


// Admin Routes Group
Route::prefix('admin')->name('admin.')->group(function () {
    // Public admin routes (login, password reset, etc.)
    Route::get('/login', function () {
        return view('admin.adminlogin');
    })->name('login');

    Route::post('/login', [AdminController::class, 'login'])->name('login.submit');

    // Protected admin routes (require admin authentication)
    Route::middleware(['admin'])->group(function () {
        // Admin Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Categories Management
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except(['show']);
        
        // Levels Management
        Route::resource('levels', \App\Http\Controllers\Admin\LevelController::class)->except(['show']);
        
        // Features Management
        Route::resource('features', \App\Http\Controllers\Admin\FeatureController::class)->except(['show']);
        
        // Locations Management
        Route::resource('locations', \App\Http\Controllers\Admin\LocationController::class)->except(['show']);
        
        // Country Codes Management
        Route::resource('country-codes', \App\Http\Controllers\Admin\CountryCodeController::class)->except(['show']);
        
        // Currencies Management
        Route::resource('currencies', \App\Http\Controllers\Admin\CurrencyController::class)->except(['show']);
        
        // Video Categories Management
        Route::resource('video-categories', \App\Http\Controllers\Admin\VideoCategoryController::class)->except(['show']);
        
        // Plans Management
        Route::resource('plans', \App\Http\Controllers\Admin\PlanController::class)->except(['show']);
        
        // Prompter Payments Management
        Route::resource('prompter-payments', \App\Http\Controllers\Admin\PrompterPaymentController::class);
        
        // Add other protected admin routes here
    });
});

// Admin Password Reset Routes
Route::get('/admin/password/reset', [AdminController::class, 'showLinkRequestForm'])->name('admin.password.request');
Route::post('/admin/password/email', [AdminController::class, 'sendResetLinkEmail'])->name('admin.password.email');
Route::get('/admin/password/reset/{token}', [AdminController::class, 'showResetForm'])->name('admin.password.reset');
Route::post('/admin/password/reset', [AdminController::class, 'reset'])->name('admin.password.update');

// Admin dashboard route is now handled by PrompterDetailController

// Prompt routes
use App\Http\Controllers\Admin\PromptController;
Route::get('/admin/displayprompts', [PromptController::class, 'displayPrompts'])->name('admin.displayprompts');
Route::get('/admin/prompt', [PromptController::class, 'index'])->name('admin.prompt.index');
Route::post('/admin/prompt', [PromptController::class, 'store'])->name('admin.prompt.store');

// Like routes for prompts (controller validates auth or admin session)
Route::post('/prompts/{id}/like', [PromptController::class, 'like'])->name('prompt.like');
Route::delete('/prompts/{id}/like', [PromptController::class, 'unlike'])->name('prompt.unlike');

Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// ... existing code ...

Route::post('/admin/register', [AdminController::class, 'register'])->name('admin.register');

// User Authentication Routes
Route::middleware(['web'])->group(function () {
    // Public routes
    Route::get('/user/login', function () {
        return view('user.userlogin');
    })->name('user.login');

    Route::post('/user/login', [UserController::class, 'login'])->name('user.login.submit');

    // Protected routes
    Route::post('/user/logout', [UserController::class, 'logout'])
    ->name('user.logout');

Route::middleware(['user.auth'])->group(function () {

    Route::get('/user/dashboard', [UserController::class, 'dashboard'])
        ->name('user.dashboard');

    Route::get('/user/profile', [UserController::class, 'profile'])
        ->name('user.profile');

    Route::put('/user/profile', [UserController::class, 'updateProfile'])
        ->name('user.profile.update');

    Route::get('/user/plans', [UserController::class, 'plans'])
        ->name('user.plans');

    Route::get('/user/plan/{id}', [UserController::class, 'showPlan'])
        ->name('user.plan.show');

    Route::get('/user/plan-purchased', [UserController::class, 'purchasedPlans'])
        ->name('user.plan-purchased');

    Route::get('/user/plan-used', [UserController::class, 'usedPlans'])
        ->name('user.plan-used');

    Route::post('/user/purchase-plan', [UserController::class, 'purchasePlan'])
        ->name('user.purchase.plan');
});

        // My Prompts route
        Route::get('/my-prompts', [App\Http\Controllers\UserController::class, 'myPrompts'])
            ->name('user.prompts.used');
    });




// Applied Prompts List
Route::get('/admin/promptinglist', [App\Http\Controllers\Admin\PromptController::class, 'appliedPrompts'])->name('admin.promptinglist');

// Approve/Reject Prompts
Route::post('/admin/prompt/{prompt}/approve', [App\Http\Controllers\Admin\PromptController::class, 'approve'])->name('admin.prompt.approve');
Route::post('/admin/prompt/{prompt}/reject', [App\Http\Controllers\Admin\PromptController::class, 'reject'])->name('admin.prompt.reject');

use App\Http\Controllers\PrompterRazorpayController;

Route::post('/razorpay/prompterindex', [PrompterRazorpayController::class, 'prompterindex']);
Route::get('/razorpay/prompterpayment', [PrompterRazorpayController::class, 'index'])->name('razorpay.prompterpayment');
Route::post('/razorpay/prompterpayment', [PrompterRazorpayController::class, 'payment'])->name('razorpay.prompterpayment.process');
Route::post('/razorpay/promptersuccess', [PrompterRazorpayController::class, 'success'])
    ->name('razorpay.promptersuccess');


//Unnati routes end
