<?php

namespace App\Http\Controllers\Auth;

use App\Events\AccountUpdateEvent;
use App\Events\PasswordResetEvent;
use App\Http\Controllers\Controller;
use App\Services\AuthService;
use App\Services\UserService;
use App\Utils\Utils;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{

    protected AuthService $authService;
    protected UserService $userService;

    public function __construct(AuthService $authService, UserService $userService) {
        $this->authService = $authService;
        $this->userService = $userService;
    }
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function handle(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email_or_phone' => 'nullable|required_without:email',
            'email' => 'nullable|email|required_without:email_or_phone',
        ]);
        $identifier = $data['email_or_phone'] ?? $data['email'];

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = $this->userService->getUserByEmail($identifier);
            if ($user) {
                PasswordResetEvent::dispatch($user, $user->email);
            }

            return back()->with('success', 'If an account exists, reset instructions have been sent.');
        }

        $user = $this->userService->getUserByEmail($data['email_or_phone']) ??
            $this->userService->findUserByPhone($data['email_or_phone']);

        if(!$user) {
            return back()->with('success', 'If an account exists, reset instructions have been sent.');
        }

        PasswordResetEvent::dispatch($user, $data['email_or_phone']);

        $channel = $user->preferred_notification_channel;

        return $channel == Utils::NOTIFICATION_CHANNEL_EMAIL ?
            redirect()->back()->with('success', "A Confirmation $channel has been sent successfully.") :
            redirect(route('auth.otp.verification', ['category' => Utils::NOTIFICATION_CATEGORY_PASSWORD_RESET]))->with('success', "A One Time Password has been sent to your phone.");

    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string'],
        ]);

//        dd($request->all());

        $user = $this->userService->getUserByEmail($request->input('email'));
        if ($user) {
            PasswordResetEvent::dispatch($user, $user->email);
        }

        return back()->with('status', 'If an account exists, reset instructions have been sent.');
    }
}
