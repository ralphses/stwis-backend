<?php

namespace App\Http\Controllers\Auth;

use App\Events\UserRegisteredEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterNewUserRequest;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{

    protected UserService $userService;

    public function __construct(UserService $userService) {
        $this->userService = $userService;
    }
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     */
    public function store(RegisterNewUserRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();

        $user = $this->userService->createNewUser($validatedData);

        event(new UserRegisteredEvent($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

}
