<x-guest-layout>
    <main class="main">
        <section class="section-box shop-template mt-60">
            <div class="container">
                <div class="row mb-100">
                    <div class="col-lg-1"></div>
                    <div class="col-lg-5">
                        <h3>Forgot Password?</h3>
                        <p class="font-md color-gray-500">Enter your email address or phone number to reset your password.</p>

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

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}" class="form-forgot-password mt-30 mb-30">
                            @csrf <!-- CSRF protection -->

                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Email Address or Phone Number *</label>
                                <input class="form-control" type="text" name="email_or_phone" value="{{ old('email_or_phone') }}" placeholder="Enter email or phone number" required autofocus>
                            </div>

                            <div class="form-group">
                                <input class="font-md-bold btn btn-buy" type="submit" value="Send Password Reset Link">
                            </div>
                        </form>

                        <div class="mt-20">
                            <span class="font-xs color-gray-500 font-medium">Remembered your password?</span>
                            <a class="font-xs color-brand-3 font-medium" href="{{ route('login') }}"> Sign In</a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="box-login-social pt-65 pl-50">
                            <h5 class="text-center">Need Further Help?</h5>
                            <div class="box-button-login mt-25">
                                <a class="btn btn-login font-md-bold color-brand-3 mb-15" href="#">
                                    Contact Support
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
