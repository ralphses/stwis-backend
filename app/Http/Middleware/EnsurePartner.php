<?php

namespace App\Http\Middleware;

use App\Utils\Utils;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePartner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user
            || $user->status !== Utils::USER_STATUS_ACTIVE
            || $user->role !== Utils::USER_ROLE_PARTNER) {
            abort(403, 'Partner access required.');
        }

        return $next($request);
    }
}
