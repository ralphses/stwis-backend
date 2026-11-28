<x-guest-layout>
    <main class="main">
        <section class="section-box shop-template mt-60">
            <div class="container">
                <div class="row mb-100">
                    <div class="col-lg-1"></div>
                    <div class="col-lg-5">
                        <h3>Reset Password</h3>
                        <p class="font-md color-gray-500">Please enter your new password below.</p>

                        <!-- Display validation errors -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.store') }}" class="form-reset-password mt-30 mb-30">
                            @csrf <!-- CSRF protection -->

                            <!-- Hidden field for the password reset token -->
                            <input type="hidden" name="token" value="{{ $request->token }}">

                            <!-- Email Address -->
                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Email Address *</label>
                                <input class="form-control" type="email" name="email" value="{{ request()->input('email') ?? '' }}" placeholder="Your email" required>
                            </div>

                            <!-- New Password -->
                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">New Password *</label>
                                <input class="form-control" type="password" name="password" placeholder="New Password" required>
                            </div>

                            <!-- Confirm New Password -->
                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Confirm New Password *</label>
                                <input class="form-control" type="password" name="password_confirmation" placeholder="Confirm New Password" required>
                            </div>

                            <div class="form-group">
                                <input class="font-md-bold btn btn-buy" type="submit" value="Reset Password">
                            </div>
                        </form>

                        <div class="mt-20">
                            <span class="font-xs color-gray-500 font-medium">Remembered your password?</span>
                            <a class="font-xs color-brand-3 font-medium" href="{{ route('login') }}"> Sign In</a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="box-login-social pt-65 pl-50">
                            <h5 class="text-center">Need Help?</h5>
                            <div class="box-button-login mt-25">
                                <a class="btn btn-login font-md-bold color-brand-3 mb-15" href="#">
                                    Contact Support
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
