<?php

namespace App\Http\Middleware;

use App\Models\User; // Namespace corrected to match Laravel convention
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated and status is set
        if (Auth::check() && Auth::user()->status) {
            $status = Auth::user()->status;
            // Logout the user
            Auth::logout();

            // Determine the appropriate message based on status
            if ($status == 1) {
                $message = 'Your account creation is pending. Please wait for approval.';
            } elseif ($status == 2) {
                $message = 'Your account has been banned. Please contact the administrator.';
            }

            // Redirect to login page with status message
            return redirect('login')->with('status', $message);
        }

        // If user is authenticated, update their online status in cache
        if (Auth::check()) {
            $expiresAt = Carbon::now()->addMinutes(1);
            $userId = Auth::user()->id;
            Cache::put('user-is-online:' . $userId, true, $expiresAt); // Added ":" as a separator
        }

        // Proceed with the request
        return $next($request);
    }
}
