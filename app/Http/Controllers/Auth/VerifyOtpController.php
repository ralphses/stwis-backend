<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class VerifyOtpController extends Controller
{
    /**
     * Verify the user's phone using the supplied OTP.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        // Ensure the user is authenticated
        $user = $request->user();

        // Check if the user has a phone number
        if (!$user->phone) {
            return Redirect::back(ResponseAlias::HTTP_UNAUTHORIZED)
                ->withErrors(['phone' => 'Phone number is required for OTP verification.']);
        }

        // Validate the OTP input from the user
        $request->validate([
            'otp' => 'required|numeric',
        ]);

//        dd($request->otp);

        // Retrieve the stored OTP from the cache using the phone number
        $storedOtp = Cache::get('otp_' . $user->phone);

//        dd($storedOtp);

        // Check if the OTP matches the stored value
        if (strcmp($request->input('otp'), $storedOtp) !== 0) {
            return Redirect::back()->withErrors(['otp' => 'Invalid OTP.']);
        }

        // If OTP is valid, mark the email (or phone) as verified
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        // Redirect to the dashboard with a successful verification flag
        return redirect()->intended(route('dashboard').'?verified=1');
    }
}
