<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use App\Services\UserService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Cache;

class AuthenticationOTPController extends Controller
{
    protected AuthService $authService;
    protected UserService $userService;

    public function __construct(AuthService $authService, UserService $userService)
    {
        $this->authService = $authService;
        $this->userService = $userService;
    }

    public function verify(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'otp' => 'required|digits:6',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        try {
            // Generate the cache key and retrieve the associated phone number
            $otp = $validatedData['otp'];
            $cacheKey = "otp_$otp";
            $otpUserPhone = Cache::get($cacheKey);

            if (!$otpUserPhone || !$this->authService->exists($otpUserPhone, $otp)) {
                return back()->withErrors(['error' => 'Invalid password reset OTP. Please try again.']);
            }

            // Retrieve the user and update the password
            $user = $this->userService->findUserByPhone($otpUserPhone);
            $user->update([
                'password' => $validatedData['password'],
                'password_login_enabled' => true,
            ]);

            return redirect()->route('login')->with('success', 'Password reset successfully. Please Login.');
        } catch (Exception $exception) {
            Log::error("Password reset failed: " . $exception->getMessage());
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

}
