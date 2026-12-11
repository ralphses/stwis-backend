<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Events\PasswordResetEvent;
use App\Models\User;
use App\Services\UserService;
use App\Utils\Utils;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use App\Services\GeneralSettingsService;

class AuthApiController extends Controller
{
    public function __construct(private UserService $userService)
    {
    }

    public function socialProviders(GeneralSettingsService $settingsService): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => ['providers' => $settingsService->getSocialProviders()],
        ]);
    }
    /**
     * Initialize the browser session and return a CSRF token for API writes.
     */
    public function csrfToken(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => ['token' => $request->session()->token()],
        ]);
    }

    /**
     * Authenticate user and return profile data.
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::query()->whereRaw('LOWER(email) = ?', [strtolower(trim($credentials['email']))])->first();
        if ($user && !$user->password_login_enabled) {
            return response()->json([
                'success' => false,
                'code' => 'PASSWORD_RESET_REQUIRED',
                'message' => 'This account uses Google sign-in. Reset your password first to enable password login, or continue with Google.',
            ], 403);
        }

        if (Auth::attempt($credentials, $request->boolean('remember', true))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status && $user->status !== Utils::USER_STATUS_ACTIVE) {
                Auth::logout();
                return response()->json([
                    'success' => false,
                    'message' => 'This account is inactive.'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'reference' => $user->reference,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'status' => $user->status,
                        'phone' => $user->phone,
                        'password_login_enabled' => (bool) $user->password_login_enabled,
                    ]
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'The provided credentials do not match our records.'
        ], 401);
    }

    /**
     * Register a new user.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        try {
            $user = User::create([
                'reference' => Str::uuid()->toString(),
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['password']),
                'password_login_enabled' => true,
                'role' => Utils::USER_ROLE_CUSTOMER,
                'status' => Utils::USER_STATUS_ACTIVE,
            ]);

            Auth::login($user);
            $request->session()->regenerate();

            return response()->json([
                'success' => true,
                'message' => 'Registration successful',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'reference' => $user->reference,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'status' => $user->status,
                        'password_login_enabled' => (bool) $user->password_login_enabled,
                    ]
                ]
            ], 201);
        } catch (Exception $e) {
            Log::error("API Register error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Registration failed.'
            ], 500);
        }
    }

    /**
     * Logout authenticated user.
     */
    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Successfully logged out'
        ]);
    }

    /**
     * Get currently authenticated user profile.
     */
    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'reference' => $user->reference,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->status,
                    'phone' => $user->phone,
                    'address' => $user->address,
                    'password_login_enabled' => (bool) $user->password_login_enabled,
                ]
            ]
        ]);
    }

    /**
     * Request password reset link / OTP.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate(['email' => 'required|email|max:255']);

        // Use the application's custom reset flow so the token includes the
        // is_otp flag and remains compatible with the reset page.
        $user = $this->userService->getUserByEmail($validated['email']);
        if ($user) {
            PasswordResetEvent::dispatch($user, $user->email);
        }

        return response()->json([
            'success' => true,
            'message' => 'If an account exists with this email, password reset instructions have been sent.'
        ]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email|max:255',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        try {
            $token = Crypt::decrypt($validated['token']);
        } catch (\Illuminate\Contracts\Encryption\DecryptException) {
            return response()->json([
                'success' => false,
                'message' => 'The reset link is invalid or has expired. Please request a new password reset link.',
            ], 422);
        }

        $user = $this->userService->getUserByEmail($validated['email']);
        $authService = app(\App\Services\AuthService::class);

        if (!is_string($token) || !$user) {
            return response()->json([
                'success' => false,
                'message' => 'The reset link is invalid or has expired. Please request a new password reset link.',
            ], 422);
        }

        if (!$authService->resetPassword($user, $validated['email'], $token, $validated['password'])) {
            return response()->json([
                'success' => false,
                'message' => 'The reset link is invalid, expired, or has already been used. Please request a new password reset link.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully. You can now sign in.',
        ]);
    }
}
