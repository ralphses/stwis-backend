<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use App\Services\UserService;
use Exception;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    protected AuthService $authService;
    protected UserService $userService;

    public function __construct(AuthService $authService, UserService $userService)
    {
        $this->authService = $authService;
        $this->userService = $userService;
    }

    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        try {
            // Decrypt the token and validate the password reset attempt
            $token = Crypt::decrypt($request->input('token'));
            $email = $request->input('email');

            if (!$this->authService->exists($email, $token)) {
                return back()->withInput(['email' => $email])
                    ->withErrors(['email' => 'Invalid password reset token. Please try again.']);
            }

            // Retrieve the user and atomically update the password while consuming the token.
            $user = $this->userService->getUserByEmail($email);
            if (!$user || !$this->authService->resetPassword($user, $email, $token, $request->input('password'))) {
                return back()->withInput(['email' => $email])
                    ->withErrors(['email' => 'Invalid or expired password reset token. Please try again.']);
            }

            return redirect()->route('login')->with('success', 'Password reset successfully. Please Login.');

        } catch (DecryptException $e) {
            Log::warning("Invalid token decryption: " . $e->getMessage());
            return back()->withInput(['email' => $request->input('email')])
                ->withErrors(['token' => 'Invalid token. Please try the password reset again.']);
        } catch (Exception $e) {
            Log::error("Password reset failed: " . $e->getMessage());
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
