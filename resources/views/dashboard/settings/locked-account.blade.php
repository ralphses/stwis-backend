<x-app-layout>
    <section class="content-main">
        <div class="content-header">
            <h2 class="content-title">Unlock Account</h2>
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
                            <form method="POST" action="{{ route('dashboard.settings.account.unlock') }}">
                                @csrf
                                @method("PUT")
                                <div class="row">
                                    <div class="col-lg-12 mb-3">
                                        <label class="form-label">Unlock Account</label>
                                        <input
                                            class="form-control @error('password') is-invalid @enderror"
                                            type="password"
                                            name="password"
                                            placeholder="Enter your password to unlock your account"
                                            required>
                                        @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <input type="text" name="category" value="{{ request()->input('category') }}" hidden>
                                <button class="btn btn-primary" type="submit">Unlock Account</button>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
