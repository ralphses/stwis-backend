@php use App\Models\User;use App\Utils\Utils; @endphp
<x-app-layout>
    <section class="content-main">
        <div class="content-header">
            <h2 class="content-title">Profile Settings</h2>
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

        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                {{ session('warning') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <section class="content-body p-xl-4">
                            <form method="POST" action="{{ route('dashboard.settings.account') }}">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="row gx-3">
                                            <!-- First Name -->
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Name</label>
                                                <input
                                                    class="form-control @error('name') is-invalid @enderror"
                                                    type="text"
                                                    name="first_name"
                                                    value="{{ old('name', $user->name) }}"
                                                    placeholder="Type here"
                                                    required>
                                                @error('name')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Email -->
                                            <div class="col-lg-6 mb-3">
                                                <label class="form-label">Email</label>
                                                <input
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    type="email"
                                                    name="email"
                                                    value="{{ old('email', $user->email) }}"
                                                    placeholder="example@mail.com"
                                                    required>
                                                @error('email')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Phone -->
                                            <div class="col-lg-6 mb-3">
                                                <label class="form-label">Phone</label>
                                                <input
                                                    class="form-control @error('phone') is-invalid @enderror"
                                                    type="tel"
                                                    name="phone"
                                                    value="{{ old('phone', $user->phone) }}"
                                                    placeholder="+1234567890">
                                                @error('phone')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Address -->
                                            <div class="col-lg-12 mb-3">
                                                <label class="form-label">Address</label>
                                                <textarea
                                                    class="form-control @error('address') is-invalid @enderror"
                                                    name="address"
                                                    rows="4"
                                                    placeholder="Type here">{{ old('address', $user->address) }}</textarea>
                                                @error('address')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Preferred Notification Channel -->
                                            <div class="col-lg-6 mb-3">
                                                <label class="form-label">Preferred Notification Channel</label>
                                                <select
                                                    class="form-control @error('preferred_notification_channel') is-invalid @enderror"
                                                    name="notification_channel"
                                                    required>
                                                    <option
                                                        value="Email" {{ old('preferred_notification_channel', $user->preferred_notification_channel) === 'Email' ? 'selected' : '' }}>
                                                        Email
                                                    </option>
                                                    <option
                                                        value="SMS" {{ old('preferred_notification_channel', $user->preferred_notification_channel) === 'SMS' ? 'selected' : '' }}>
                                                        SMS
                                                    </option>
                                                </select>
                                                @error('preferred_notification_channel')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2FA Section -->
                                <div class="row gx-3">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Enable Two-Factor Authentication</label>
                                        <select
                                            class="form-control @error('two_factor_authentication_enabled') is-invalid @enderror"
                                            name="two_factor_enabled"
                                            required>
                                            <option
                                                value="0" {{ old('two_factor_authentication_enabled', $user->two_factor_authentication_enabled) === 0 ? 'selected' : '' }}>
                                                Disabled
                                            </option>
                                            <option
                                                value="1" {{ old('two_factor_authentication_enabled', $user->two_factor_authentication_enabled) === 1 ? 'selected' : '' }}>
                                                Enabled
                                            </option>
                                        </select>
                                        @error('two_factor_authentication_enabled')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- 2FA Channel -->
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">2FA Channel</label>
                                        <select
                                            class="form-control @error('two_factor_authentication_channel') is-invalid @enderror"
                                            name="two_factor_channel"
                                            required>
                                            <option
                                                value="Email" {{ old('two_factor_authentication_channel', $user->two_factor_authentication_channel) === 'Email' ? 'selected' : '' }}>
                                                Email
                                            </option>
                                            <option
                                                value="SMS" {{ old('two_factor_authentication_channel', $user->two_factor_authentication_channel) === 'SMS' ? 'selected' : '' }}>
                                                SMS
                                            </option>
                                        </select>
                                        @error('two_factor_authentication_channel')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <input type="text" name="category"
                                       value="{{ Utils::NOTIFICATION_CATEGORY_ACCOUNT_UPDATE }}" id="" hidden>


                                <button class="btn btn-primary" type="submit">Save Changes</button>
                            </form>

                            <hr class="my-5">
                            <div class="row" style="max-width:920px">
                                <div class="col-md">
                                    <article class="box mb-3 bg-light p-3">
                                        <h6>Update Password</h6>
                                        <form method="POST" action="{{ route('dashboard.settings.account.password') }}">
                                            @csrf
                                            @method('PUT')

                                            <!-- Current Password -->
                                            <div class="mb-3">
                                                <label for="current_password" class="form-label">Current
                                                    Password</label>
                                                <input
                                                    type="password"
                                                    class="form-control @error('current_password') is-invalid @enderror"
                                                    id="current_password"
                                                    name="current_password"
                                                    placeholder="Enter current password"
                                                    required>
                                                @error('current_password')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- New Password -->
                                            <div class="mb-3">
                                                <label for="new_password" class="form-label">New Password</label>
                                                <input
                                                    type="password"
                                                    class="form-control @error('new_password') is-invalid @enderror"
                                                    id="new_password"
                                                    name="new_password"
                                                    placeholder="Enter new password"
                                                    required>
                                                @error('new_password')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Confirm New Password -->
                                            <div class="mb-3">
                                                <label for="new_password_confirmation" class="form-label">Confirm New
                                                    Password</label>
                                                <input
                                                    type="password"
                                                    class="form-control @error('new_password_confirmation') is-invalid @enderror"
                                                    id="new_password_confirmation"
                                                    name="new_password_confirmation"
                                                    placeholder="Re-enter new password"
                                                    required>
                                                @error('new_password_confirmation')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <input type="text" name="category"
                                                   value="{{ Utils::NOTIFICATION_CATEGORY_PASSWORD_UPDATE }}" id=""
                                                   hidden>
                                            <button type="submit" class="btn btn-primary">Update Password</button>
                                        </form>
                                    </article>
                                </div>
                                <div class="col-md">
                                    <article class="box mb-3 bg-light">
                                        <form action="{{ route('dashboard.settings.account.lock') }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="category"
                                                   value="{{ Utils::NOTIFICATION_CATEGORY_LOCK_ACCOUNT }}">
                                            <button type="submit"
                                                    class="btn float-end btn-warning rounded btn-sm font-md">Lock
                                            </button>
                                        </form>
                                        <h6>Lock Account</h6>
                                        <small class="text-muted d-block" style="width:70%">You can unlock your account
                                            at any moment.</small>
                                    </article>

                                    <article class="box mb-3 bg-light">
                                        <form action="{{ route('dashboard.settings.account.delete') }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="category"
                                                   value="{{ Utils::NOTIFICATION_CATEGORY_DELETE_ACCOUNT }}">
                                            <button type="submit"
                                                    class="btn float-end btn-danger rounded btn-sm font-md">Deactivate
                                            </button>
                                        </form>
                                        <h6>Remove Account</h6>
                                        <small class="text-muted d-block" style="width:70%">Once you delete your
                                            account, there is no going back.</small>
                                    </article>
                                </div>

                            </div>

                        </section>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-header">
            <h2 class="content-title">System Settings</h2>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row gx-5">
                    <div class="col-lg-12">
                        <section class="content-body p-xl-4">
                            <h5>Hero Section Settings</h5>
                            <!-- Tabs Navigation -->
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="hero-major-tab" data-bs-toggle="tab" href="#hero-major" role="tab" aria-controls="hero-major" aria-selected="true">Hero Section Major</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="hero-minor1-tab" data-bs-toggle="tab" href="#hero-minor1" role="tab" aria-controls="hero-minor1" aria-selected="false">Hero Section Minor 1</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="hero-minor2-tab" data-bs-toggle="tab" href="#hero-minor2" role="tab" aria-controls="hero-minor2" aria-selected="false">Hero Section Minor 2</a>
                                </li>
                            </ul>

                            <!-- Tabs Content -->
                            <div class="tab-content">
                                <!-- Hero Section Major Form -->
                                <div class="tab-pane fade show active" id="hero-major" role="tabpanel" aria-labelledby="hero-major-tab">
                                    <form method="POST" action="{{ route('dashboard.settings.system.hero.update', ['type' => Utils::HERO_SECTION_MAJOR]) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Small Heading</label>
                                                <input type="text" class="form-control" name="small_heading" maxlength="15" value="{{ old('small_heading', $heroMajor->small_heading ?? "") }}" required>
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Primary Heading</label>
                                                <input type="text" class="form-control" name="primary_heading" maxlength="15" value="{{ old('primary_heading', $heroMajor->primary_heading ?? "") }}" required>
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Secondary Heading</label>
                                                <input type="text" class="form-control" name="secondary_heading" maxlength="22" value="{{ old('secondary_heading', $heroMajor->secondary_heading ?? "") }}" required>
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label for="bidding_status" class="form-label">Category for Shop Now</label>
                                                <select class="form-select" name="shop_now">
                                                    @foreach($productCategories as $productCategory)
                                                        <option value="{{ $productCategory['reference'] }}">{{ $productCategory['name'] }}</option>
                                                    @endforeach
                                                </select>
                                                @error('shop_now')
                                                <p class="text-danger">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Description</label>
                                                <textarea class="form-control" name="description" rows="3" required minlength="20" maxlength="200">{{ old('description', $heroMajor->description ?? "") }}</textarea>
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label for="bidding_status" class="form-label">Background Color</label>
                                                <select class="form-select" name="bg_color">
                                                    @foreach($backgroundColours as $name => $backgroundColour)
                                                        <option value="{{ $backgroundColour }}">{{ $name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('bg_color')
                                                <p class="text-danger">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Image</label>
                                                <input type="file" class="form-control" name="image">
                                            </div>

                                        </div>

                                        <button class="btn btn-primary" type="submit">Save Major Section</button>
                                    </form>
                                </div>

                                <!-- Hero Section Minor 1 Form -->
                                <div class="tab-pane fade" id="hero-minor1" role="tabpanel" aria-labelledby="hero-minor1-tab">
                                    <form method="POST" action="{{ route('dashboard.settings.system.hero.update', ['type' => Utils::HERO_SECTION_MINOR_ONE]) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="mb-3 col-12">
                                                <label class="form-label">Primary Heading</label>
                                                <input type="text" class="form-control" name="primary_heading" maxlength="20" value="{{ old('primary_heading', $heroMinor1->primary_heading ?? "") }}" required>
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Small Heading</label>
                                                <input type="text" class="form-control" name="small_heading" maxlength="15" value="{{ old('small_heading', $heroMinor1->small_heading ?? "") }}" required>
                                            </div>

                                            <div class="mb-3 col-6">
                                                <label for="bidding_status" class="form-label">Category for Shop Now</label>
                                                <select class="form-select" name="shop_now">
                                                    @foreach($productCategories as $productCategory)
                                                        <option value="{{ $productCategory['reference'] }}">{{ $productCategory['name'] }}</option>
                                                    @endforeach
                                                </select>
                                                @error('shop_now')
                                                <p class="text-danger">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Description</label>
                                                <textarea class="form-control" name="description" rows="3" required minlength="20" maxlength="200">{{ old('description', $heroMinor1->description ?? "") }}</textarea>
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label for="bidding_status" class="form-label">Background Color</label>
                                                <select class="form-select" name="bg_color">
                                                    @foreach($backgroundColours as $name => $backgroundColour)
                                                        <option value="{{ $backgroundColour }}">{{ $name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('bg_color')
                                                <p class="text-danger">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Image</label>
                                                <input type="file" class="form-control" name="image">
                                            </div>
                                        </div>
                                        <button class="btn btn-primary" type="submit">Save Minor Section 1</button>
                                    </form>
                                </div>

                                <!-- Hero Section Minor 2 Form -->
                                <div class="tab-pane fade" id="hero-minor2" role="tabpanel" aria-labelledby="hero-minor2-tab">
                                    <form method="POST" action="{{ route('dashboard.settings.system.hero.update', ['type' => Utils::HERO_SECTION_MINOR_TWO]) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="mb-3 col-12">
                                                <label class="form-label">Primary Heading</label>
                                                <input type="text" class="form-control" name="primary_heading" maxlength="10" value="{{ old('primary_heading', $heroMinor2->primary_heading ?? "") }}" required>
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Small Heading</label>
                                                <input type="text" class="form-control" name="small_heading" maxlength="15" value="{{ old('small_heading', $heroMinor2->small_heading ?? "") }}" required>
                                            </div>


                                            <div class="mb-3 col-6">
                                                <label for="bidding_status" class="form-label">Category for Shop Now</label>
                                                <select class="form-select" name="shop_now">
                                                    @foreach($productCategories as $productCategory)
                                                        <option value="{{ $productCategory['reference'] }}">{{ $productCategory['name'] }}</option>
                                                    @endforeach
                                                </select>
                                                @error('shop_now')
                                                <p class="text-danger">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Description</label>
                                                <textarea class="form-control" name="description" rows="3" required minlength="20" maxlength="200">{{ old('description', $heroMinor2->description ?? "") }}</textarea>
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label for="bidding_status" class="form-label">Background Color</label>
                                                <select class="form-select" name="bg_color">
                                                    @foreach($backgroundColours as $name => $backgroundColour)
                                                        <option value="{{ $backgroundColour }}">{{ $name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('bg_color')
                                                <p class="text-danger">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div class="mb-3 col-6">
                                                <label class="form-label">Image</label>
                                                <input type="file" class="form-control" name="image">
                                            </div>
                                        </div>
                                        <button class="btn btn-primary" type="submit">Save Minor Section 2</button>
                                    </form>
                                </div>
                            </div>
                        </section>

                    </div>
                </div>
            </div>
        </div>

    @can('isCustomer', User::class)
            <div class="card">
                <div class="card-body">
                    <div class="row gx-5">
                        <div class="col-lg-12">
                            <section class="content-body p-xl-4">
                                <form method="POST"
                                      action="{{ route('dashboard.settings.customers.shipping.update') }}">
                                    @csrf
                                    <input type="text" name="category" id=""
                                           value="{{ Utils::NOTIFICATION_CATEGORY_SHIPPING_DETAIL }}" hidden>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="row gx-3">

                                                <!-- Customer Shipping Details Section -->
                                                <div class="col-lg-12 mt-4">
                                                    <h4>Customer Shipping Details</h4>
                                                </div>

                                                <!-- Shipping Address -->
                                                <div class="col-lg-12 mb-3">
                                                    <label class="form-label">Shipping Address</label>
                                                    <input
                                                        class="form-control @error('shipping_address') is-invalid @enderror"
                                                        type="text"
                                                        name="shipping_address"
                                                        value="{{ old('shipping_address', $customerDetail->shipping_address ?? '') }}"
                                                        placeholder="Type your shipping address here"
                                                        required>
                                                    @error('shipping_address')
                                                    <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <!-- Shipping City -->
                                                <div class="col-lg-6 mb-3">
                                                    <label class="form-label">Shipping City</label>
                                                    <input
                                                        class="form-control @error('shipping_city') is-invalid @enderror"
                                                        type="text"
                                                        name="shipping_city"
                                                        value="{{ old('shipping_city', $customerDetail->shipping_city ?? '') }}"
                                                        placeholder="Type your shipping city here"
                                                        required>
                                                    @error('shipping_city')
                                                    <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <!-- Shipping State -->
                                                <div class="col-lg-6 mb-3">
                                                    <label class="form-label">Shipping State</label>
                                                    <input
                                                        class="form-control @error('shipping_state') is-invalid @enderror"
                                                        type="text"
                                                        name="shipping_state"
                                                        value="{{ old('shipping_state', $customerDetail->shipping_state ?? '') }}"
                                                        placeholder="Type your shipping state here"
                                                        required>
                                                    @error('shipping_state')
                                                    <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <!-- Contact Phone -->
                                                <div class="col-lg-6 mb-3">
                                                    <label class="form-label">Contact Phone</label>
                                                    <input
                                                        class="form-control @error('contact_phone') is-invalid @enderror"
                                                        type="tel"
                                                        name="contact_phone"
                                                        value="{{ old('contact_phone', $customerDetail->contact_phone ?? '') }}"
                                                        placeholder="+1234567890"
                                                        required>
                                                    @error('contact_phone')
                                                    <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <button class="btn btn-primary" type="submit">Save Changes</button>
                                </form>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        @endcan
    </section>
</x-app-layout>
