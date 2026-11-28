<?php

namespace App\Http\Middleware;

use App\Utils\Utils;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class CheckInactiveAccount
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Ensure user is authenticated before checking
        if (Auth::check()) {
            $user = Auth::user();

            // Check if the account is inactive
            if ($user->status === Utils::USER_STATUS_INACTIVE && Route::currentRouteName() !== 'dashboard.settings.account.locked') {
                return Redirect::route('dashboard.settings.account.locked', ['category' => Utils::NOTIFICATION_CATEGORY_UNLOCK_ACCOUNT]);
            }
        }

        return $next($request);
    }
}
