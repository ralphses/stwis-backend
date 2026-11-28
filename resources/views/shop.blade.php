
<x-guest-layout>
    <main class="main">
        <div class="section-box">
            <div class="breadcrumbs-div">
                <div class="container">
                </div>
            </div>
        </div>
        <div class="section-box shop-template mt-30">
            <div class="container">
                <div class="box-swiper slider-shop-2">
                    <div class="swiper-container swiper-group-3">
                        <div class="swiper-wrapper pt-5">
                            @foreach ($bestSellingProducts as $product)
                                <div class="swiper-slide">
                                    <div class="card-grid-style-2">
                                        <div class="image-box">
                                            <a href="{{ route('product', $product->reference) }}">
                                                <img src="{{ asset($product->main_image_url) }}"
                                                     alt="{{ $product->title }}">
                                            </a>
                                        </div>
                                        <div class="info-right">
                                            <a class="color-brand-3 font-sm-bold"
                                               href="{{ route('product', $product->reference) }}">
                                                {{ $product->title }}
                                            </a>
                                            <div class="rating">
                                                @for ($i = 0; $i < $product->current_rating; $i++)
                                                    <img src="{{ asset('assets/guest/imgs/template/icons/star.svg') }}"
                                                         alt="Ecom">
                                                @endfor
                                            </div>
                                            <div class="price-info">
                                                <strong
                                                    class="font-lg-bold color-brand-3 price-main">N{{ number_format($product->price) }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="swiper-button-next swiper-button-next-group-3"></div>
                    <div class="swiper-button-prev swiper-button-prev-group-3"></div>
                </div>
            </div>
        </div>

        <div class="section-box shop-template mt-30">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="sidebar-ads">
                            <div class="bg-electronic"><span class="big-deal mb-5">Big deal</span>
                                <h4 class="font-25">Electronic</h4>
                                <p class="font-16 color-brand-3">Hot devices, Latest trending</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="banner-top-gray-100">
                            <div class="banner-ads-top mb-30"><a href="#"><img
                                        src="{{asset("assets/guest/imgs/page/shop/grid-2/banner.png")}}" alt="Ecom"></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-9 order-first order-lg-last">
                        <div class="box-filters mt-0 pb-5 border-bottom">
                            <div class="row">
                                <div class="col-xl-2 col-lg-3 mb-10 text-lg-start text-center">
                                    <a class="btn btn-filter font-sm color-brand-3 font-medium" href="#ModalFiltersForm" data-bs-toggle="modal">All Filters</a>
                                </div>
                                <div class="col-xl-10 col-lg-9 mb-10 text-lg-end text-center">
                <span class="font-sm color-gray-900 font-medium border-1-right span">
                    Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} results
                </span>
                                    <div class="d-inline-block">
                                        <span class="font-sm color-gray-500 font-medium">Sort by:</span>
                                        <div class="dropdown dropdown-sort border-1-right">
                                            <button class="btn dropdown-toggle font-sm color-gray-900 font-medium" id="dropdownSort" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                {{ request('sort') === 'created_at' && request('direction') === 'asc' ? 'Latest products' : 'Oldest products' }}
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownSort" style="margin: 0px;">
                                                <li>
                                                    <a class="dropdown-item {{ request('sort') === 'created_at' && request('direction') === 'asc' ? 'active' : '' }}" href="{{ route('shop', array_merge(request()->query(), ['sort' => 'created_at', 'direction' => 'asc'])) }}">
                                                        Latest products
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item {{ request('sort') === 'created_at' && request('direction') === 'desc' ? 'active' : '' }}" href="{{ route('shop', array_merge(request()->query(), ['sort' => 'created_at', 'direction' => 'desc'])) }}">
                                                        Oldest products
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="d-inline-block">
                                        <span class="font-sm color-gray-500 font-medium">Show</span>
                                        <div class="dropdown dropdown-sort border-1-right">
                                            <button class="btn dropdown-toggle font-sm color-gray-900 font-medium" id="dropdownSort2" type="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-display="static">
                                                {{ request('quantity', 30) }} items
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownSort2">
                                                @foreach([30, 50, 100] as $quantity)
                                                    <li>
                                                        <a class="dropdown-item {{ request('quantity', 30) == $quantity ? 'active' : '' }}" href="{{ route('shop', array_merge(request()->query(), ['quantity' => $quantity])) }}">
                                                            {{ $quantity }} items
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-20">
                            @foreach($products as $product)
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                                    <div class="card-grid-style-3">
                                        <div class="card-grid-inner">
                                            <div class="image-box">
                                                <a href="{{ route('product', ['productReference' => $product->reference]) }}">
                                                    <img src="{{ asset($product->main_image_url) }}" alt="Ecom">
                                                </a>
                                            </div>
                                            <div class="info-right">
                                                <a class="font-xs color-gray-500" href="{{ route('product', ['productReference' => $product->reference]) }}">{{ $product->brand }}</a><br>
                                                <a class="color-brand-3 font-sm-bold" href="{{ route('product', ['productReference' => $product->reference]) }}">{{ $product->title }}</a>
                                                <div class="rating">
                                                    @for($count = 0; $count < $product->current_rating; $count++)
                                                        <img src="{{ asset('assets/guest/imgs/template/icons/star.svg') }}" alt="Ecom">
                                                    @endfor
                                                </div>
                                                <div class="price-info">
                                                    <strong class="font-lg-bold color-brand-3 price-main">N{{ number_format($product->price) }}</strong>
                                                </div>
                                               @if($product->bidding == 1)
                                                    <div class="mt-20 box-btn-cart">
                                                        <a class="btn btn-cart" href="{{ route('product', ['productReference' => $product->reference]) }}">Make a Bid</a>
                                                    </div>
                                                @else
                                                    <div class="mt-20 box-btn-cart">
                                                        <a class="btn btn-cart" href="{{ route('product', ['productReference' => $product->reference]) }}">View</a>
                                                    </div>
                                               @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-center mt-4 mb-3">
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $products->currentPage() == 1 ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $products->previousPageUrl() }}" aria-label="Previous">Prev</a>
                                </li>

                                @php
                                    $start = max(1, $products->currentPage() - 3);
                                    $end = min($start + 6, $products->lastPage());
                                @endphp

                                @if($start > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products->url(1) }}">1</a>
                                    </li>
                                    @if($start > 2)
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#">...</a>
                                        </li>
                                    @endif
                                @endif

                                @for ($page = $start; $page <= $end; $page++)
                                    <li class="page-item {{ $products->currentPage() == $page ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $products->url($page) }}">{{ $page }}</a>
                                    </li>
                                @endfor

                                @if($end < $products->lastPage())
                                    @if($end < $products->lastPage() - 1)
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#">...</a>
                                        </li>
                                    @endif
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products->url($products->lastPage()) }}">{{ $products->lastPage() }}</a>
                                    </li>
                                @endif

                                <li class="page-item {{ $products->currentPage() == $products->lastPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $products->nextPageUrl() }}" aria-label="Next">Next</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-3 order-last order-lg-first">
                        <div class="sidebar-border mb-0">
                            <div class="sidebar-head">
                                <h6 class="color-gray-900">Product Categories</h6>
                            </div>
                            <div class="sidebar-content">
                                <ul class="list-nav-arrow">
                                    @foreach($categories as $category)
                                        <li>
                                            <a href="{{ route('shop', ['category' => $category->reference]) }}">{{$category->name}}
                                                <span class="number">{{ $category->products_count }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                        <li>
                                            <a href="{{ route('categories') }}">All Categories
                                            </a>
                                        </li>
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
        <form method="GET" action="{{ route('shop') }}">
            <div class="modal fade" id="ModalFiltersForm" tabindex="-1" aria-hidden="true" style="display: none;">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content apply-job-form">
                        <div class="modal-header">
                            <h5 class="modal-title color-gray-1000 filters-icon">Advance Filters</h5>
                            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-30">
                            <div class="row">
                                <div class="col-w-1">
                                    <h6 class="color-gray-900 mb-0">Brands</h6>
                                    <ul class="list-checkbox">

                                        @for($count = 0; $count < count($brands); ++$count)
                                            <li>
                                                <label class="cb-container">
                                                    <input type="checkbox" name="brand[]" value="{{ $brands[$count]->brand }}"><span class="text-small">{{ $brands[$count]->brand }}</span><span class="checkmark"></span>
                                                </label>
                                            </li>
                                        @endfor
                                    </ul>
                                </div>

                                <div class="col-w-1">
                                    <h6 class="color-gray-900 mb-0">Shipping options</h6>
                                    <ul class="list-checkbox">
                                        <li>
                                            <label class="cb-container">
                                                <input type="radio" name="shipping" value="free"><span class="text-small">Free Shipping</span><span class="checkmark"></span>
                                            </label>
                                        </li>
                                        <li>
                                            <label class="cb-container">
                                                <input type="radio" name="shipping" value="paid"><span class="text-small">Paid Shipping</span><span class="checkmark"></span>
                                            </label>
                                        </li>
                                    </ul>
                                    <h6 class="color-gray-900 mb-0 mt-40">Rating</h6>
                                    <ul class="list-checkbox">
                                        <li>
                                            <label class="cb-container">
                                                <input type="checkbox" name="rating[]" value="5">
                                                <a href="#"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><span
                                                        class="ml-10 font-xs color-gray-500 d-inline-block align-top">(5 stars)</span>
                                                </a>
                                                <span class="checkmark"></span>
                                            </label>
                                        </li>

                                        <li>
                                            <label class="cb-container">
                                                <input type="checkbox" name="rating[]" value="4">
                                                <a href="#"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                        alt="Ecom"><span
                                                        class="ml-10 font-xs color-gray-500 d-inline-block align-top">(4 stars)</span></a>

                                                <span class="checkmark"></span>
                                            </label>
                                        </li>

                                        <li>
                                            <label class="cb-container">
                                                <input type="checkbox" name="rating[]" value="3">
                                                <a href="#"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                        alt="Ecom"><span
                                                        class="ml-10 font-xs color-gray-500 d-inline-block align-top">(3 stars)</span></a>

                                                <span class="checkmark"></span>
                                            </label>
                                        </li>

                                        <li>
                                            <label class="cb-container">
                                                <input type="checkbox" name="rating[]" value="2">
                                                <a href="#"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                        alt="Ecom"><span
                                                        class="ml-10 font-xs color-gray-500 d-inline-block align-top">(2 stars)</span></a>

                                                <span class="checkmark"></span>
                                            </label>
                                        </li>

                                        <li>
                                            <label class="cb-container">
                                                <input type="checkbox" name="rating[]" value="1">
                                                <a href="#"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                        alt="Ecom"><img
                                                        src="{{asset("assets/guest/imgs/template/icons/star-gray.svg")}}"
                                                        alt="Ecom"><span
                                                        class="ml-10 font-xs color-gray-500 d-inline-block align-top">(1 star)</span></a>

                                                <span class="checkmark"></span>
                                            </label>
                                        </li>
                                    </ul>
                                </div>

                                <div class="col-w-1">
                                    <h6 class="color-gray-900 mb-0">Bidding Availability</h6>
                                    <ul class="list-checkbox">
                                        <li>
                                            <label class="cb-container">
                                                <input type="radio" name="bidding" value="1"><span class="text-small">Open for bidding</span><span class="checkmark"></span>
                                            </label>
                                        </li>

                                        <li>
                                            <label class="cb-container">
                                                <input type="radio" name="bidding" value="0"><span class="text-small">Not Open for bidding</span><span class="checkmark"></span>
                                            </label>
                                        </li>

                                    </ul>
                                    <h6 class="color-gray-900 mb-0">By Views</h6>
                                    <ul class="list-checkbox">
                                        <li>
                                            <label class="cb-container">
                                                <input type="radio" name="views" value="1"><span class="text-small">Most viewed</span><span class="checkmark"></span>
                                            </label>
                                        </li>

                                        <li>
                                            <label class="cb-container">
                                                <input type="radio" name="views" value="0"><span class="text-small">Less Viewed</span><span class="checkmark"></span>
                                            </label>
                                        </li>

                                    </ul>
                                </div>

                                <div class="col-w-2">
                                    <h6 class="color-gray-900 mb-0">Colors</h6>
                                    <ul class="list-checkbox">
                                        @foreach($colors as $color)
                                            <li>
                                                <label class="cb-container">
                                                    <input type="checkbox" name="colors[]" value="{{ $color }}"><span class="text-small">{{ $color }}</span><span class="checkmark"></span>
                                                </label>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <h6 class="color-gray-900 mb-20 mt-40">Price Range</h6>
                                    <div class="d-flex">
                                        <div class="mr-15">
                                            <input type="number" class="form-control" name="min_price" placeholder="Min Price" min="0" step="1">
                                        </div>
                                        <div>
                                            <input type="number" class="form-control" name="max_price" placeholder="Max Price" min="0" step="1">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer justify-content-start pl-30">
                                <button type="submit" class="btn btn-buy w-auto">Apply Filter</button>
                                <a class="btn font-sm-bold color-gray-500" href="{{ route('shop') }}">Reset Filter</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="modal fade" id="ModalQuickview" tabindex="-1" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-xl">
                <div class="modal-content apply-job-form">
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="modal-body p-30">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="gallery-image">
                                    <div class="galleries-2">
                                        <div class="detail-gallery">
                                            <div class="product-image-slider-2">
                                                <figure class="border-radius-10"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-1.jpg"
                                                        alt="product image"></figure>
                                                <figure class="border-radius-10"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-2.jpg"
                                                        alt="product image"></figure>
                                                <figure class="border-radius-10"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-3.jpg"
                                                        alt="product image"></figure>
                                                <figure class="border-radius-10"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-4.jpg"
                                                        alt="product image"></figure>
                                                <figure class="border-radius-10"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-5.jpg"
                                                        alt="product image"></figure>
                                                <figure class="border-radius-10"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-6.jpg"
                                                        alt="product image"></figure>
                                                <figure class="border-radius-10"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-7.jpg"
                                                        alt="product image"></figure>
                                            </div>
                                        </div>
                                        <div class="slider-nav-thumbnails-2">
                                            <div>
                                                <div class="item-thumb"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-1.jpg"
                                                        alt="product image"></div>
                                            </div>
                                            <div>
                                                <div class="item-thumb"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-2.jpg"
                                                        alt="product image"></div>
                                            </div>
                                            <div>
                                                <div class="item-thumb"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-3.jpg"
                                                        alt="product image"></div>
                                            </div>
                                            <div>
                                                <div class="item-thumb"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-4.jpg"
                                                        alt="product image"></div>
                                            </div>
                                            <div>
                                                <div class="item-thumb"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-5.jpg"
                                                        alt="product image"></div>
                                            </div>
                                            <div>
                                                <div class="item-thumb"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-6.jpg"
                                                        alt="product image"></div>
                                            </div>
                                            <div>
                                                <div class="item-thumb"><img
                                                        src="assets/guest/imgs/page/product/img-gallery-7.jpg"
                                                        alt="product image"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="box-tags">
                                    <div class="d-inline-block mr-25"><span class="font-sm font-medium color-gray-900">Category:</span><a
                                            class="link" href="#">Smartphones</a></div>
                                    <div class="d-inline-block"><span
                                            class="font-sm font-medium color-gray-900">Tags:</span><a class="link"
                                                                                                      href="#">Blue</a>,<a
                                            class="link" href="#">Smartphone</a></div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="product-info">
                                    <h5 class="mb-15">SAMSUNG Galaxy S22 Ultra, 8K Camera & Video, Brightest Display
                                        Screen, S Pen Pro</h5>
                                    <div class="info-by"><span
                                            class="bytext color-gray-500 font-xs font-medium">by</span><a
                                            class="byAUthor color-gray-900 font-xs font-medium"
                                            href="shop-vendor-list.html"> Ecom Tech</a>
                                        <div class="rating d-inline-block"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><img
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><span class="font-xs color-gray-500 font-medium"> (65 reviews)</span></div>
                                    </div>
                                    <div class="border-bottom pt-10 mb-20"></div>
                                    <div class="box-product-price">
                                        <h3 class="color-brand-3 price-main d-inline-block mr-10">$2856.3</h3><span class="color-gray-500 price-line font-xl line-througt">$3225.6</span>
                                    </div>
                                    <div class="product-description mt-10 color-gray-900">
                                        <ul class="list-dot">
                                            <li>8k super steady video</li>
                                            <li>Nightography plus portait mode</li>
                                            <li>50mp photo resolution plus bright display</li>
                                            <li>Adaptive color contrast</li>
                                            <li>premium design & craftmanship</li>
                                            <li>Long lasting battery plus fast charging</li>
                                        </ul>
                                    </div>
                                    <div class="box-product-color mt-10">
                                        <p class="font-sm color-gray-900">Color:<span class="color-brand-2 nameColor">Pink Gold</span></p>
                                        <ul class="list-colors">
                                            <li class="disabled"><img src="assets/guest/imgs/page/product/img-gallery-1.jpg" alt="Ecom" title="Pink"></li>
                                            <li><img src="assets/guest/imgs/page/product/img-gallery-2.jpg" alt="Ecom" title="Gold"></li>
                                            <li><img src="assets/guest/imgs/page/product/img-gallery-3.jpg" alt="Ecom" title="Pink Gold"></li>
                                            <li><img src="assets/guest/imgs/page/product/img-gallery-4.jpg" alt="Ecom" title="Silver"></li>
                                            <li class="active"><img src="assets/guest/imgs/page/product/img-gallery-5.jpg" alt="Ecom" title="Pink Gold"></li>
                                            <li class="disabled"><img src="assets/guest/imgs/page/product/img-gallery-6.jpg" alt="Ecom" title="Black"></li>
                                            <li class="disabled"><img src="assets/guest/imgs/page/product/img-gallery-7.jpg" alt="Ecom" title="Red"></li>
                                        </ul>
                                    </div>
                                    <div class="box-product-style-size mt-10">
                                        <div class="row">
                                            <div class="col-lg-12 mb-10">
                                                <p class="font-sm color-gray-900">Style:<span class="color-brand-2 nameStyle">S22</span></p>
                                                <ul class="list-styles">
                                                    <li class="disabled" title="S22 Ultra">S22 Ultra</li>
                                                    <li class="active" title="S22">S22</li>
                                                    <li title="S22 + Standing Cover">S22 + Standing Cover</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-12 mb-10">
                                                <p class="font-sm color-gray-900">Size:<span class="color-brand-2 nameSize">512GB</span></p>
                                                <ul class="list-sizes">
                                                    <li class="disabled" title="1GB">1GB</li>
                                                    <li class="active" title="512 GB">512 GB</li>
                                                    <li title="256 GB">256 GB</li>
                                                    <li title="128 GB">128 GB</li>
                                                    <li class="disabled" title="64GB">64GB</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="buy-product mt-5">
                                        <p class="font-sm mb-10">Quantity</p>
                                        <div class="box-quantity">
                                            <div class="input-quantity">
                                                <input class="font-xl color-brand-3" type="text" value="1"><span class="minus-cart"></span><span class="plus-cart"></span>
                                            </div>
                                            <div class="button-buy"><a class="btn btn-cart" href="shop-cart.html">Add to cart</a><a class="btn btn-buy" href="shop-checkout.html">Buy now</a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-guest-layout>
