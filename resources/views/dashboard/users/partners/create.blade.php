@php use App\Models\ProductCategory; @endphp
<x-app-layout>
    <section class="content-main">
        <div class="content-header">
            <h2 class="content-title">Become a Partner</h2>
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
                            <form method="POST" action="{{ route('dashboard.partners.store') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="row gx-3">
                                            <!-- Business Name -->
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Business Name</label>
                                                <input
                                                    class="form-control @error('business_name') is-invalid @enderror"
                                                    type="text"
                                                    name="business_name"
                                                    value="{{ old('business_name') }}"
                                                    placeholder="Enter your business name"
                                                    required>
                                                @error('business_name')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Business Address -->
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Business Address</label>
                                                <textarea
                                                    class="form-control @error('business_address') is-invalid @enderror"
                                                    name="business_address"
                                                    rows="3"
                                                    placeholder="Enter your business address"
                                                    required>{{ old('business_address') }}</textarea>
                                                @error('business_address')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <!-- Product Categories -->
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Product Categories</label>
                                                <div class="row">
                                                    @foreach (ProductCategory::all() as $category)
                                                        <div class="col-lg-4">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="product_categories[]"
                                                                       value="{{ $category->reference }}"
                                                                    {{ in_array($category->reference, old('product_categories', [])) ? 'checked' : '' }}>
                                                                <label class="form-check-label">{{ $category->name }}</label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                @error('product_categories')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button class="btn btn-primary" type="submit">Submit Application</button>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
