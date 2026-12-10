<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Utils\Utils;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use App\Services\GeneralSettingsService;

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
        return $this->social($request, 'google');
    }

    public function facebook(Request $request): RedirectResponse
    {
        return $this->social($request, 'facebook');
    }

    private function social(Request $request, string $provider): RedirectResponse
    {
        try {
            if (!app(GeneralSettingsService::class)->isSocialProviderEnabled($provider)) {
                return $this->googleFailure('social_provider_disabled');
            }

            $socialUser = Socialite::driver($provider)->user();
            $email = Str::lower(trim((string) $socialUser->getEmail()));

            if ($email === '') {
                return $this->googleFailure('google_email_missing');
            }

            $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();

            if ($user && $user->status !== Utils::USER_STATUS_ACTIVE) {
                Log::warning('Blocked Google login for inactive user', ['user_id' => $user->id]);
                return $this->googleFailure('account_inactive');
            }

            if (!$user) {
                $user = User::query()->create([
                    'reference' => Str::uuid()->toString(),
                    'name' => $socialUser->getName() ?: $email,
                    'email' => $email,
                    'password' => Str::uuid()->toString(),
                    'password_login_enabled' => false,
                    'email_verified_at' => now(),
                    'google_id' => $provider === 'google' ? $socialUser->getId() : null,
                    'avatar' => $socialUser->getAvatar(),
                    'role' => Utils::USER_ROLE_CUSTOMER,
                    'status' => Utils::USER_STATUS_ACTIVE,
                ]);
            } else {
                $user->forceFill([
                    'google_id' => $provider === 'google' ? ($socialUser->getId() ?: $user->google_id) : $user->google_id,
                    'avatar' => $socialUser->getAvatar() ?: $user->avatar,
                    'email_verified_at' => $user->email_verified_at ?: now(),
                ])->save();
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->to($this->dashboardUrl($user));

        } catch (Exception $e) {
            Log::error('Google authentication failed', ['exception' => $e]);
            return $this->googleFailure('google_auth_failed');
        }
    }

    private function dashboardUrl(User $user): string
    {
        $path = match ($user->role) {
            Utils::USER_ROLE_ADMIN, Utils::USER_ROLE_SUPER_ADMIN => '/admin/dashboard',
            Utils::USER_ROLE_PARTNER => '/partner/dashboard',
            default => '/dashboard',
        };

        return rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/') . $path;
    }

    private function googleFailure(string $code): RedirectResponse
    {
        return redirect()->to(rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/') . '/login?error=' . urlencode($code));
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
