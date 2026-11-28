<x-guest-layout>
    <main class="main">
        <section class="section-box shop-template mt-60">
            <div class="container">
                <div class="row mb-100">
                    <div class="col-lg-1"></div>
                    <div class="col-lg-5">
                        <h3>Sign In</h3>
                        <p class="font-md color-gray-500">Login to access your account.</p>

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

                        <!-- Display validation errors -->
                        @if (session('success'))
                            <div class="alert alert-success">
                               {{ session('success') }}
                            </div>
                        @endif

                        <!-- Display validation errors -->
                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="form-login mt-30 mb-30">
                            @csrf <!-- CSRF protection -->

                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Email Address or Phone Number *</label>
                                <input class="form-control" type="text" name="login" value="{{ old('login') }}" placeholder="you@example.com or 07012345678" required autofocus>
                            </div>

                            <input name="redirect" value="{{request()->get('redirect')}}" hidden="">
                            <input name="cart" value="{{request()->get('cart')}}" hidden="">

                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Password *</label>
                                <input class="form-control" type="password" name="password" placeholder="Password" required>
                            </div>

                            <div class="form-group d-flex justify-content-between">
                                <div>
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label" for="remember">Remember me</label>
                                </div>
                                <a href="{{ route('password.request') }}" class="font-xs color-brand-3">Forgot your password?</a>
                            </div>

                            <div class="form-group">
                                <input class="font-md-bold btn btn-buy" type="submit" value="Sign In">
                            </div>
                        </form>

                        <div class="mt-20">
                            <span class="font-xs color-gray-500 font-medium">Don't have an account?</span>
                            <a class="font-xs color-brand-3 font-medium" href="{{ route('register') }}"> Create an account</a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="box-login-social pt-65 pl-50">
                            <h5 class="text-center">Or Use Social Network Account</h5>
                            <div class="box-button-login mt-25">
                                <a class="btn btn-login font-md-bold color-brand-3 mb-15" href="{{ route('socialite.redirect', 'google') }}">
                                    Sign in with <img src="{{ asset('assets/guest/imgs/page/account/google.svg') }}" alt="Google">
                                </a>
                                <a class="btn btn-login font-md-bold color-brand-3 mb-15" href="{{ route('socialite.redirect', 'facebook') }}">
                                    Sign in with <span class="color-blue font-md-bold">Facebook</span>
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
