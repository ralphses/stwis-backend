<x-guest-layout>
    <main class="main">
        <section class="section-box shop-template mt-60">
            <div class="container">
                <div class="row mb-100">
                    <div class="col-lg-1"></div>
                    <div class="col-lg-5">
                        <h3>Create an account</h3>
                        <p class="font-md color-gray-500">Access to all features. No credit card required.</p>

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

                        <form method="POST" action="{{ route('register') }}" class="form-register mt-30 mb-30">
                            @csrf <!-- CSRF protection -->

                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Full Name *</label>
                                <input class="form-control" type="text" name="name" value="{{ old('name') }}" placeholder="Your full name" required autofocus>
                            </div>

                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Email Address</label>
                                <input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com">
                            </div>

                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Phone Number</label>
                                <input class="form-control" type="tel" name="phone" value="{{ old('phone') }}" placeholder="Your phone number">
                            </div>

                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Password *</label>
                                <input class="form-control" type="password" name="password" placeholder="Password" required>
                            </div>

                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Confirm Password *</label>
                                <input class="form-control" type="password" name="password_confirmation" placeholder="Confirm Password" required>
                            </div>

                            <div class="form-group">
                                <input class="font-md-bold btn btn-buy" type="submit" value="Sign Up">
                            </div>
                        </form>

                        <div class="mt-20">
                            <span class="font-xs color-gray-500 font-medium">Already have an account?</span>
                            <a class="font-xs color-brand-3 font-medium" href="{{ route('login') }}"> Sign In</a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="box-login-social pt-65 pl-50">
                            <h5 class="text-center">Use Social Network Account</h5>
                            <div class="box-button-login mt-25">
                                <a class="btn btn-login font-md-bold color-brand-3 mb-15" href="{{ route('socialite.redirect', 'google') }}">
                                    Sign up with <img src="{{ asset('assets/guest/imgs/page/account/google.svg') }}" alt="Google">
                                </a>
                                <a class="btn btn-login font-md-bold color-brand-3 mb-15" href="{{ route('socialite.redirect', 'facebook') }}">
                                    Sign up with <span class="color-blue font-md-bold">Facebook</span>
                                </a>
                            </div>
                            <div class="mt-10 text-center">
                                <span class="font-xs color-gray-900">Want to partner with us?</span>
                                <a class="color-brand-1 font-xs" href="#">Create a free business account</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
