<x-guest-layout>
    <main class="main">
        <section class="section-box shop-template mt-60">
            <div class="container">
                <div class="row mb-100">
                    <div class="col-lg-1"></div>
                    <div class="col-lg-5">
                        <h3>Verify Your Account</h3>
                        <p class="font-md color-gray-500">
                            A verification link has been sent to your email, or an OTP has been sent to your phone. Please verify to proceed.
                        </p>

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

                        <form method="POST" action="{{ route('verification.verify-otp') }}" class="form-verify mt-30 mb-30">
                            @csrf <!-- CSRF protection -->

                            <!-- OTP Input Field -->
                            <div class="form-group">
                                <label class="mb-5 font-sm color-gray-700">Enter OTP (if received on phone)</label>
                                <input class="form-control" type="text" name="otp" placeholder="Enter OTP">
                            </div>

                            <div class="form-group">
                                <input class="font-md-bold btn btn-buy" type="submit" value="Verify Account">
                            </div>
                        </form>

                        <!-- Countdown Timer and Resend Button -->
                        <div class="mt-20">
                            <span class="font-xs color-gray-500 font-medium">
                                Didn't receive the email or OTP? Please wait <span id="countdown">2:00</span> minutes to resend.
                            </span>
                            <form id="resendForm" method="POST" action="{{ route('verification.send') }}" class="form-resend mt-20" style="display:none;">
                                @csrf <!-- CSRF protection -->
                                <button class="btn btn-outline-brand" type="submit" id="resendBtn" disabled>Resend Verification</button>
                            </form>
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

    <!-- JavaScript for Countdown Timer -->
    <script>
        // Countdown logic
        let countdownElement = document.getElementById('countdown');
        let resendBtn = document.getElementById('resendBtn');
        let resendForm = document.getElementById('resendForm');
        let timeLeft = 120; // 2 minutes in seconds

        let countdownTimer = setInterval(function() {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;

            if (seconds < 10) {
                seconds = '0' + seconds;
            }

            countdownElement.innerText = `${minutes}:${seconds}`;

            if (timeLeft <= 0) {
                clearInterval(countdownTimer);
                resendForm.style.display = 'block';
                resendBtn.disabled = false;
            }

            timeLeft--;
        }, 1000);
    </script>
</x-guest-layout>
