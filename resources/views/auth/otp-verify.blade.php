<x-guest-layout>
    <main class="main">
        <section class="section-box shop-template mt-60">
            <div class="container">
                <div class="row mb-100">
                    <div class="col-lg-1"></div>
                    <div class="col-lg-5">
                        <h3>OTP Verification</h3>
                        <p class="font-md color-gray-500">Please enter the OTP sent to your email or phone.</p>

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

                        <form method="POST" action="{{ route('auth.otp.verification') }}" class="form-otp-verification mt-30 mb-30">
                            @csrf <!-- CSRF protection -->
                            <input type="text" name="category" id="" value="{{ request()->input('category') }}" hidden>

                            <!-- OTP Field -->
                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Enter OTP *</label>
                                <input class="form-control" type="text" name="otp" placeholder="Enter OTP" required maxlength="6">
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

                            <!-- Submit Button -->
                            <div class="form-group">
                                <input class="font-md-bold btn btn-buy" type="submit" value="Update Password" id="verify-bt">
                            </div>
                        </form>

                        <div class="mt-20">
                            <span class="font-xs color-gray-500 font-medium">Didn't receive the OTP?</span>
                            <button class="font-xs color-brand-3 font-medium btn btn-link" id="resend-btn" disabled>
                                Resend OTP
                            </button>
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize the timer and elements
            const resendButton = document.getElementById('resend-btn');
            const verifyButton = document.getElementById('verify-btn');
            let countdown = 60; // 60 seconds

            // Disable the verify button initially
            verifyButton.disabled = true;

            // Function to enable the resend button and reset the timer
            function enableResendButton() {
                resendButton.disabled = false;
                countdown = 60;
            }

            // Countdown function for enabling the verify button
            const timer = setInterval(function () {
                if (countdown <= 0) {
                    clearInterval(timer);
                    verifyButton.disabled = false; // Enable the verify button after 60 seconds
                } else {
                    countdown--;
                }
            }, 1000);

            // Event listener for form submission
            document.querySelector('.form-otp-verification').addEventListener('submit', function () {
                resendButton.disabled = true; // Disable resend button on submission
                setTimeout(enableResendButton, 60000); // Re-enable after 60 seconds
            });
        });
    </script>
</x-guest-layout>
