<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Utils\Utils;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        $this->checkForCart($request->input('cart'));
        return redirect()->intended(route($request->get('redirect') ?? 'dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * @throws ValidationException
     */
    public function google(Request $request): RedirectResponse
    {
        try {
            // Get the authenticated user from Google
            $googleUser = Socialite::driver('google')->user();

            // Find or create the user
            $user = User::query()->firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName(),
                    'password' => Hash::make(Str::uuid()), // Use a random UUID as a password placeholder
                    'email_verified_at' => now(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                ]
            );

            // Update the user's status if needed
            if ($user->status !== Utils::USER_STATUS_ACTIVE) {
                $user->update([
                    'status' => Utils::USER_STATUS_ACTIVE,
                    'password' => Hash::make(Str::uuid()), // Ensure password security
                ]);
            }

            // Log the user in
            Auth::login($user, true);
            
            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');
            return redirect()->to($frontendUrl . '/dashboard');

        } catch (Exception $e) {
            Log::error($e->getMessage());

            // Handle exceptions with validation error
            throw ValidationException::withMessages([
                'google_token' => trans('auth.failed'),
            ]);
        }
    }

    /**
     * @param mixed $cartReference
     * @return void
     */
    public function checkForCart(mixed $cartReference): void
    {
        if ($cartReference && is_string($cartReference)) {
            session()->put(Utils::CART_REFERENCE, $cartReference);
        }
    }

}
