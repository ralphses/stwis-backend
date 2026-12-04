<?php

namespace App\Http\Middleware;

use App\Utils\Utils;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(401, 'Authentication required.');
        }

        if ($user->status !== Utils::USER_STATUS_ACTIVE || $user->role !== Utils::USER_ROLE_CUSTOMER) {
            abort(403, 'Only customer accounts may apply to become partners.');
        }

        return $next($request);
    }
}
