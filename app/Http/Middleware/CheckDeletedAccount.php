<?php

namespace App\Http\Middleware;

use App\Utils\Utils;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckDeletedAccount
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Check if the account is marked as deleted
            if ($user->status === Utils::USER_STATUS_DELETED) {
                Auth::logout();
                return redirect(route('login'))->withErrors(['login' => 'These credentials do not match our records.']);
            }
        }

        return $next($request);
    }
}
