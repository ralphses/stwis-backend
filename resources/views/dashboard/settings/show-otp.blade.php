<x-app-layout>
    <section class="content-main">
        <div class="content-header">
            <h2 class="content-title">Verify OTP</h2>
            <p class="text-muted">Please enter the OTP sent to your registered phone number to verify your account update.</p>
        </div>

        <!-- Session Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <section class="content-body p-xl-4">
                            <form method="POST" action="{{ route('dashboard.settings.account.confirm.otp') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12 mb-3">
                                        <label class="form-label">One-Time Password (OTP)</label>
                                        <input
                                            class="form-control @error('otp') is-invalid @enderror"
                                            type="number"
                                            name="otp"
                                            placeholder="Enter OTP here"
                                            required>
                                        @error('otp')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <input type="text" name="category" value="{{ request()->input('category') }}" id="" hidden>
                                <button class="btn btn-primary" type="submit">Verify OTP</button>
                            </form>

                            <hr class="my-5">
                            <div class="row" style="max-width:920px">
                                <div class="col-md">
                                    <article class="box mb-3 bg-light p-3">
                                        <p>Didn’t receive the OTP? <a href="{{ route('dashboard.settings.account.resend.otp') }}" class="text-primary">Resend OTP</a></p>
                                    </article>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
