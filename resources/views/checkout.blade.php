<x-guest-layout>
    <main class="main">
        <div class="section-box">
            <div class="breadcrumbs-div">
                <div class="container">
                </div>
            </div>
        </div>
        <section class="section-box shop-template">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="box-border">

                            <div class="row">
                                <div class="col-lg-12">
                                    <h5 class="font-md-bold color-brand-3 mt-15 mb-20">Shipping address</h5>
                                </div>

                                <form action="{{ route('order.place') }}" method="POST">
                                    @csrf
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control font-sm @error('name') is-invalid @enderror"
                                                   type="text" placeholder="Full Name*" name="name"
                                                   value="{{ old('name', auth()->user()->name ?? '') }}">
                                            @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control font-sm @error('address') is-invalid @enderror"
                                                   type="text" placeholder="Address 1*" name="address"
                                                   value="{{ old('address', auth()->user()->address ?? '') }}">
                                            @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control font-sm @error('address2') is-invalid @enderror"
                                                   type="text" placeholder="Address 2 (Optional)" name="address2"
                                                   value="{{ old('address2') }}">
                                            @error('address2')
                                            <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <select id="state-select"
                                                    class="form-control font-sm select-style1 color-gray-700 @error('state') is-invalid @enderror"
                                                    name="state">
                                                <option value="">Select State</option>
                                                @foreach(array_keys($statesAndCapital) as $state)
                                                    <option
                                                        value="{{ $state }}" {{ old('state') == $state ? 'selected' : '' }}>{{ $state }}</option>
                                                @endforeach
                                            </select>
                                            @error('state')
                                            <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <select id="lga-select"
                                                    class="form-control font-sm select-style1 color-gray-700 @error('lga') is-invalid @enderror"
                                                    name="lga">
                                                <option value="">Select Local Government Area</option>
                                                <!-- LGAs will be dynamically populated here -->
                                            </select>
                                            @error('lga')
                                            <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control font-sm @error('landmark') is-invalid @enderror"
                                                   type="text" placeholder="Landmark/Bus Stop*" name="landmark"
                                                   value="{{ old('landmark') }}">
                                            @error('landmark')
                                            <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input class="form-control font-sm @error('phone') is-invalid @enderror"
                                                   type="text" placeholder="Phone*" name="phone"
                                                   value="{{ old('phone', auth()->user()->phone) }}">
                                            @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group mb-0">
                                            <textarea
                                                class="form-control font-sm @error('additionalInfo') is-invalid @enderror"
                                                placeholder="Additional Information (optional)" name="additionalInfo"
                                                rows="5">{{ old('additionalInfo') }}</textarea>
                                            @error('additionalInfo')
                                            <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="row mt-20">
                                        <div class="col-lg-6 col-5 mb-20"><a
                                                class="btn font-sm-bold color-brand-1 arrow-back-1"
                                                href="{{ route('cart') }}">Return to Cart</a></div>
                                        <div class="col-lg-6 col-7 mb-20 text-end">
                                            <button type="submit" class="btn btn-buy w-auto arrow-next">Place an Order
                                            </button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="box-border">
                            <h5 class="font-md-bold mb-20">Your Order</h5>
                            <div class="listCheckout">
                                <div class="item-wishlist">
                                    @foreach($productItems as $item)
                                        <div class="wishlist-product">
                                            <div class="product-wishlist">
                                                <div class="product-image"><a href="{{ route('product', ['productReference' => $item->getProduct()->reference]) }}"><img
                                                            src="{{$item->getProduct()->main_image_url}}"
                                                            alt="Ecom"></a></div>
                                                <div class="product-info"><a href="{{ route('product', ['productReference' => $item->getProduct()->reference]) }}">
                                                        <h6 class="color-brand-3">{{ $item->getProduct()->title }}</h6></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="wishlist-status">
                                            <h5 class="color-gray-500">x{{$item->getQuantity()}}</h5>
                                        </div>
                                        <div class="wishlist-price">
                                            <h4 class="color-brand-3 font-lg-bold">N{{ number_format($item->getAmount()) }}</h4>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-0">

                            <div class="row">
                                <div class="col-lg-6 col-6"><span class="font-md-bold color-brand-3">Total</span>
                                </div>
                                <div class="col-lg-6 col-6 text-end"><span
                                        class="font-lg-bold color-brand-3">N{{$cartItems->getTotal()}}</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>
        <section class="section-box mt-90 mb-50">
            <div class="container">
                <ul class="list-col-5">
                    <li>
                        <div class="item-list">
                            <div class="icon-left"><img src="{{asset("assets/guest/imgs/template/delivery.svg")}}"
                                                        alt="Ecom"></div>
                            <div class="info-right">
                                <h5 class="font-lg-bold color-gray-100">Free Delivery</h5>
                                <p class="font-sm color-gray-500">From all orders over $10</p>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="item-list">
                            <div class="icon-left"><img src="{{asset("assets/guest/imgs/template/support.svg")}}"
                                                        alt="Ecom"></div>
                            <div class="info-right">
                                <h5 class="font-lg-bold color-gray-100">Support 24/7</h5>
                                <p class="font-sm color-gray-500">Shop with an expert</p>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="item-list">
                            <div class="icon-left"><img src="{{asset("assets/guest/imgs/template/voucher.svg")}}"
                                                        alt="Ecom"></div>
                            <div class="info-right">
                                <h5 class="font-lg-bold color-gray-100">Gift voucher</h5>
                                <p class="font-sm color-gray-500">Refer a friend</p>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="item-list">
                            <div class="icon-left"><img src="{{asset("assets/guest/imgs/template/return.svg")}}"
                                                        alt="Ecom"></div>
                            <div class="info-right">
                                <h5 class="font-lg-bold color-gray-100">Return &amp; Refund</h5>
                                <p class="font-sm color-gray-500">Free return over $200</p>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="item-list">
                            <div class="icon-left"><img src="{{asset("assets/guest/imgs/template/secure.svg")}}"
                                                        alt="Ecom"></div>
                            <div class="info-right">
                                <h5 class="font-lg-bold color-gray-100">Secure payment</h5>
                                <p class="font-sm color-gray-500">100% Protected</p>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </section>
        <section class="section-box box-newsletter">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-7 col-sm-12">
                        <h3 class="color-white">Subscrible &amp; Get <span class="color-warning">10%</span> Discount
                        </h3>
                        <p class="font-lg color-white">Get E-mail updates about our latest shop and <span
                                class="font-lg-bold">special offers.</span></p>
                    </div>
                    <div class="col-lg-4 col-md-5 col-sm-12">
                        <div class="box-form-newsletter mt-15">
                            <form class="form-newsletter">
                                <input class="input-newsletter font-xs" value="" placeholder="Your email Address">
                                <button class="btn btn-brand-2">Sign Up</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="modal fade" id="ModalFiltersForm" tabindex="-1" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-xl">
                <div class="modal-content apply-job-form">
                    <div class="modal-header">
                        <h5 class="modal-title color-gray-1000 filters-icon">Addvance Fillters</h5>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-30">
                        <div class="row">
                            <div class="col-w-1">
                                <h6 class="color-gray-900 mb-0">Brands</h6>
                                <ul class="list-checkbox">
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox" checked="checked"><span
                                                class="text-small">Apple</span><span class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Samsung</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Baseus</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Remax</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Handtown</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Elecom</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Razer</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Auto Focus</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Nillkin</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Logitech</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">ChromeBook</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-w-1">
                                <h6 class="color-gray-900 mb-0">Special offers</h6>
                                <ul class="list-checkbox">
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">On sale</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox" checked="checked"><span class="text-small">FREE shipping</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Big deals</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Shop Mall</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                </ul>
                                <h6 class="color-gray-900 mb-0 mt-40">Ready to ship in</h6>
                                <ul class="list-checkbox">
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">1 business day</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox" checked="checked"><span class="text-small">1&ndash;3 business days</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">in 1 week</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Shipping now</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-w-1">
                                <h6 class="color-gray-900 mb-0">Ordering options</h6>
                                <ul class="list-checkbox">
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span
                                                class="text-small">Accepts gift cards</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Customizable</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox" checked="checked"><span class="text-small">Can be gift-wrapped</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Installment 0%</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                </ul>
                                <h6 class="color-gray-900 mb-0 mt-40">Rating</h6>
                                <ul class="list-checkbox">
                                    <li class="mb-5"><a href="#"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><span
                                                class="ml-10 font-xs color-gray-500 d-inline-block align-top">(5 stars)</span></a>
                                    </li>
                                    <li class="mb-5"><a href="#"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                alt="Ecom"><span
                                                class="ml-10 font-xs color-gray-500 d-inline-block align-top">(4 stars)</span></a>
                                    </li>
                                    <li class="mb-5"><a href="#"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                alt="Ecom"><span
                                                class="ml-10 font-xs color-gray-500 d-inline-block align-top">(3 stars)</span></a>
                                    </li>
                                    <li class="mb-5"><a href="#"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                alt="Ecom"><span
                                                class="ml-10 font-xs color-gray-500 d-inline-block align-top">(2 stars)</span></a>
                                    </li>
                                    <li class="mb-5"><a href="#"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                alt="Ecom"><span
                                                class="ml-10 font-xs color-gray-500 d-inline-block align-top">(1 star)</span></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-w-2">
                                <h6 class="color-gray-900 mb-0">Material</h6>
                                <ul class="list-checkbox">
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span class="text-small">Nylon (8)</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span
                                                class="text-small">Tempered Glass (5)</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox" checked="checked"><span class="text-small">Liquid Silicone Rubber (5)</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="cb-container">
                                            <input type="checkbox"><span
                                                class="text-small">Aluminium Alloy (3)</span><span
                                                class="checkmark"></span>
                                        </label>
                                    </li>
                                </ul>
                                <h6 class="color-gray-900 mb-20 mt-40">Product tags</h6>
                                <div><a class="btn btn-border mr-5" href="#">Games</a><a class="btn btn-border mr-5"
                                                                                         href="#">Electronics</a><a
                                        class="btn btn-border mr-5" href="#">Video</a><a class="btn btn-border mr-5"
                                                                                         href="#">Cellphone</a><a
                                        class="btn btn-border mr-5" href="#">Indoor</a><a class="btn btn-border mr-5"
                                                                                          href="#">VGA Card</a><a
                                        class="btn btn-border mr-5" href="#">USB</a><a class="btn btn-border mr-5"
                                                                                       href="#">Lightning</a><a
                                        class="btn btn-border mr-5" href="#">Camera</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-start pl-30"><a class="btn btn-buy w-auto" href="#">Apply
                            Fillter</a><a class="btn font-sm-bold color-gray-500" href="#">Reset Fillter</a></div>
                </div>
            </div>
        </div>
    </main>
    <script>
        document.getElementById('state-select').addEventListener('change', function () {
            const state = this.value;
            if (state) {
                document.getElementById('lga-select').innerHTML = '<option value="">Select Local Government Area</option>';
                // Send the state to the server to fetch LGAs
                fetch(`{{ route('state.lgas') }}?state=${state}`)
                    .then(response => response.json())
                    .then(lgas => {
                        const lgaSelect = document.getElementById('lga-select');
                        lgaSelect.innerHTML = '<option value="">Select Local Government Area</option>'; // Clear previous LGAs
                        lgas.forEach(function (lga) {
                            const option = document.createElement('option');
                            option.value = lga;
                            option.text = lga;
                            lgaSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching LGAs:', error);
                    });
            } else {
                document.getElementById('lga-select').innerHTML = '<option value="">Select Local Government Area</option>';
            }
        });
    </script>
</x-guest-layout>
