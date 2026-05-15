<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Response;

class TrackUserActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = null;

        // Check for standard Auth user
        if (Auth::check()) {
            $user = Auth::user();
        }
        // Check for custom session user
        elseif ($request->session()->has('user')) {
            $sessionUser = $request->session()->get('user');
            $user = \App\Models\User::find($sessionUser['id']);
        }

        if ($user) {
            $now = now();

            // If user was active in the last 5 minutes, update the total active time
            if ($user->last_activity) {
                // Ensure last_activity is a Carbon instance
                $lastActivity = $user->last_activity;
                if (!($lastActivity instanceof \Carbon\Carbon)) {
                    $lastActivity = Carbon::parse($lastActivity);
                }

                // Calculate absolute difference
                $diffInSeconds = $now->diffInSeconds($lastActivity, true);

                Log::info("Tracking Activity: User {$user->id}. Last: {$lastActivity}, Now: {$now}, Diff: {$diffInSeconds}");

                // Only count if the last activity was within 5 minutes (300 seconds)
                if ($diffInSeconds <= 300) {
                    $user->total_active_seconds += $diffInSeconds;
                    Log::info("Added {$diffInSeconds}s to user {$user->id}. Total: {$user->total_active_seconds}");

                    // Safety check for negative values (should not happen with abs diff, but just in case of overflow/db weirdness)
                    if ($user->total_active_seconds < 0) {
                        $user->total_active_seconds = 0;
                    }
                } else {
                    Log::info("Diff {$diffInSeconds}s > 300s. Ignoring duration.");
                }
            } else {
                Log::info("First activity for user {$user->id}");
            }

            // Update the last activity timestamp
            $user->last_activity = $now;
            $user->save();
        }

        return $next($request);
    }
}
