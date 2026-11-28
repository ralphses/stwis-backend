@php use Illuminate\Support\Str; @endphp
<x-guest-layout>
    <main class="main">
        <section class="section-box">
            <div class="banner-hero banner-1">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="box-swiper">
                                <div class="swiper-container swiper-group-1">
                                    <div class="swiper-wrapper">
                                        @foreach($heroSectionSettings as $heroSectionSetting)
                                            <div class="swiper-slide">
                                                <div class="banner-big {{  $heroSectionSetting->bg_color }}"
                                                     style="background-image: url({{ asset($heroSectionSetting->image) }})">
                                                    <span
                                                        class="font-sm text-uppercase">{{ $heroSectionSetting->small_heading }}</span>
                                                    <h2 class="mt-10">{{ $heroSectionSetting->secondary_heading }}</h2>
                                                    <h1>{{ $heroSectionSetting->primary_heading }}</h1>
                                                    <div class="row">
                                                        <div class="col-lg-5 col-md-7 col-sm-12">
                                                            <p class="font-sm color-brand-3">{{ $heroSectionSetting->description }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-30"><a class="btn btn-brand-2"
                                                                          href="{{ route('shop', ['category' => $heroSectionSetting->shop_now_link]) }}">Shop
                                                            now</a></div>
                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
                                    <div class="swiper-pagination swiper-pagination-1"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="row">
                                <div class="col-lg-12 col-md-6 col-sm-12">
                                    <div class="banner-small banner-small-1 {{ $minor1->bg_color }}"
                                         style="background-image: url({{ asset( $minor1->image ) }})"><span
                                            class="color-danger text-uppercase font-sm-lh32">{{ $minor1->small_heading }}</span>
                                        <h4 class="mb-10">{{ $minor1->primary_heading }}</h4>
                                        <p class="color-brand-3 font-desc"
                                           style="max-width: 50%">{{ Str::substr($minor1->description, 0, 25) }}</p>
                                        <div class="mt-20"><a class="btn btn-brand-3 btn-arrow-right"
                                                              href="{{ route('shop', ['category' => $minor1->shop_now_link]) }}">Shop
                                                now</a></div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-6 col-sm-12">
                                    <div class="banner-small banner-small-2 {{ $minor2->bg_color }}"
                                         style="background-image: url({{ asset( $minor2->image ) }})"><span
                                            class="color-danger text-uppercase font-sm-lh32">{{ $minor2->small_heading }}</span>
                                        <h4 class="mb-10">{{ $minor2->primary_heading }}</h4>
                                        <p class="color-brand-3 font-desc"
                                           style="max-width: 50%">{{ Str::substr($minor2->description, 0, 25) }}</p>
                                        <div class="mt-20"><a class="btn btn-brand-2 btn-arrow-right"
                                                              href="{{ route('shop', ['category' => $minor2->shop_now_link]) }}">Shop
                                                now</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-box">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <h3>Featured Categories</h3>
                        <p class="font-base">Choose your necessary products from this feature categories. <a class="btn btn-view-all font-md-bold" href="{{ route('categories') }}">View All</a></p>
                    </div>
                </div>
                <div class="mt-50">
                    <div class="row">
                        @foreach($categories as $category)
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card-grid-style-2 card-grid-style-2-small hover-up">
                                    <div class="image-box"><a href="{{ route('shop', ['category' => $category->reference]) }}"><img
                                                src="{{asset($category->image)}}"
                                                alt="Ecom"></a></div>
                                    <div class="info-right"><a class="color-brand-3 font-sm-bold" href="{{ route('shop', ['category' => $category->reference]) }}">
                                            <h6>{{ $category->name }}</h6></a>
                                        <ul class="list-links-disc">
                                            @foreach($category->subCategories as $subCategory)
                                                <li><a class="font-sm" href="{{ route('shop', ['subCategory' => $subCategory->reference]) }}">{{ $subCategory->name }}</a></li>
                                            @endforeach
                                        </ul>
                                        <a class="btn btn-gray-abs" href="{{ route('shop', ['category' => $category->reference]) }}">View all</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </section>

        <section class="section-box pt-50">
            <div class="container">
                <div class="head-main">
                    <div class="row">
                        <div class="col-xl-7 col-lg-6">
                            <h3 class="mb-5">Best Sellers</h3>
                            <p class="font-base color-gray-500">Special products in this month.</p>
                        </div>

                    </div>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="tab-all" role="tabpanel" aria-labelledby="tab-all">
                        <div class="list-products-5">
                            @foreach($bestSellingProducts as $product)
                                <div class="card-grid-style-3">
                                    <div class="card-grid-inner">
                                        <div class="image-box"><a
                                                href="{{ route('product', ['productReference' => $product->reference])  }}"><img
                                                    src="{{asset($product->main_image_url)}}"
                                                    alt="Ecom"></a></div>
                                        <div class="info-right"><a
                                                class="color-brand-3 font-sm-bold" href="{{ route('product', ['productReference' => $product->reference]) }}">{{ $product->title }}</a>
                                            <div class="rating">
                                                @for($count = 0; $count < $product->current_rating; $count++)
                                                    <img src="{{asset("assets/guest/imgs/page/home/template/icon/star.svg")}}" alt="Ecom">
                                                @endfor
                                            </div>
                                            <div class="price-info"><strong class="font-lg-bold color-brand-3 price-main">N{{number_format($product->price)}}</strong></div>
                                            <div class="mt-20 box-btn-cart"><a class="btn btn-cart" href="{{ route('cart', ["product" => $product->reference]) }}">Add
                                                    To Cart</a></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <section class="section-box pt-50">
            <div class="container">
                <div class="head-main">
                    <div class="row">
                        <div class="col-xl-7 col-lg-6">
                            <h3 class="mb-5">New Arrivals</h3>
                            <p class="font-base color-gray-500">Explore our latest items</p>
                        </div>

                    </div>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="tab-all" role="tabpanel" aria-labelledby="tab-all">
                        <div class="list-products-5">
                            @foreach($newestProducts as $product)
                                <div class="card-grid-style-3">
                                    <div class="card-grid-inner">
                                        <div class="image-box"><a
                                                href="{{ route('product', ['productReference' => $product->reference])  }}"><img
                                                    src="{{asset($product->main_image_url)}}"
                                                    alt="Ecom"></a></div>
                                        <div class="info-right"><a
                                                class="color-brand-3 font-sm-bold" href="{{ route('product', ['productReference' => $product->reference]) }}">{{ $product->title }}</a>
                                            <div class="rating">
                                                @for($count = 0; $count < $product->current_rating; $count++)
                                                    <img src="{{asset("assets/guest/imgs/page/home/template/icon/star.svg")}}" alt="Ecom">
                                                @endfor
                                            </div>
                                            <div class="price-info"><strong class="font-lg-bold color-brand-3 price-main">N{{number_format($product->price)}}</strong></div>
                                            <div class="mt-20 box-btn-cart"><a class="btn btn-cart" href="{{ route('cart', ["product" => $product->reference]) }}">Add
                                                    To Cart</a></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </section>
{{--        <section class="section-box pt-50">--}}
{{--            <div class="container">--}}
{{--                <div class="head-main bd-gray-200">--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-lg-6">--}}
{{--                            <h3 class="mb-5">Latest Deals</h3>--}}
{{--                            <p class="font-base color-gray-500">Special products in this month.</p>--}}
{{--                        </div>--}}
{{--                        <div class="col-lg-6 text-end">--}}
{{--                            <div class="box-all-hurry">--}}
{{--                                <div class="d-inline-block box-text-hurryup"><span class="font-md-bold color-gray-900">Hurry up!</span><br><span--}}
{{--                                        class="font-xs color-gray-500">Offers end in:</span></div>--}}
{{--                                <div class="box-count box-count-square hide-period">--}}
{{--                                    <div class="deals-countdown" data-countdown="2023/08/25 00:00:00"></div>--}}
{{--                                </div>--}}
{{--                                <a class="btn btn-view-all font-md-bold" href="shop-single-product.html">View All</a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="row">--}}
{{--                    <div class="col-lg-8">--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">--}}
{{--                                <div class="card-grid-style-3">--}}
{{--                                    <div class="card-grid-inner">--}}
{{--                                        <div class="tools"><a class="btn btn-trend btn-tooltip mb-10" href="#"--}}
{{--                                                              aria-label="Trend"></a><a--}}
{{--                                                class="btn btn-wishlist btn-tooltip mb-10" href="shop-wishlist.html"--}}
{{--                                                aria-label="Add To Wishlist"></a><a--}}
{{--                                                class="btn btn-compare btn-tooltip mb-10" href="shop-compare.html"--}}
{{--                                                aria-label="Compare"></a><a class="btn btn-quickview btn-tooltip"--}}
{{--                                                                            aria-label="Quick view"--}}
{{--                                                                            href="#ModalQuickview"--}}
{{--                                                                            data-bs-toggle="modal"></a></div>--}}
{{--                                        <div class="image-box"><span class="label bg-brand-2">-17%</span><a--}}
{{--                                                href="shop-single-product.html"><img--}}
{{--                                                    src="{{asset("assets/guest/imgs/page/homepage1/imgsp1.png")}}"--}}
{{--                                                    alt="Ecom"></a>--}}
{{--                                        </div>--}}
{{--                                        <div class="info-right"><span--}}
{{--                                                class="font-xs color-gray-500">Samsung</span><br><a--}}
{{--                                                class="color-brand-3 font-sm-bold" href="{{ route('item') }}">Samsung--}}
{{--                                                30-100 inches The Freestyle FHD HDR Smart Projector</a>--}}
{{--                                            <div class="rating"><img src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom">--}}
{{--                                                <span class="font-xs color-gray-500">(65)</span>--}}
{{--                                            </div>--}}
{{--                                            <div class="price-info"><strong--}}
{{--                                                    class="font-lg-bold color-brand-3 price-main">$2856.3</strong><span--}}
{{--                                                    class="color-gray-500 price-line">$3225.6</span></div>--}}
{{--                                            <div class="mt-20"><a class="btn btn-cart" href="{{ route('cart') }}">Add To--}}
{{--                                                    Cart</a></div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </section>--}}
        <section class="section-box mt-50">
            <div class="container">
                <div class="row">
                    <div class="col-xl-4 col-lg-12">

                        <div class="banner-2 bg-xbox" style="background-image: url({{ asset("assets/guest/imgs/page/home/xbox.png") }});"><span class="color-danger text-uppercase">Flat 20% off</span>
                            <h3 class="font-30">Microsoft</h3>
                            <h4 class="font-59">Xbox</h4>
                            <h5 class="font-55 mb-15">Series S</h5>
                            <div class="mt-25"><a class="btn btn-brand-2 btn-arrow-right" href="{{ route('shop') }}">Shop
                                    Now</a></div>
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-12">
                        <div class="image-gallery">
                            <div class="image-big">
                                <div class="banner-img-left bg-controller" style="background-image: url({{asset("assets/guest/imgs/page/home/controller.png")}});">
                                    <h3 class="font-33 mb-10">Xbox Core Wireless Controller</h3>
                                    <p class="font-18">Aqua Shift Special Edition</p>
                                    <div class="mt-25"><a class="btn btn-info btn-arrow-right"
                                                          href="{{ route('shop') }}">Shop Now</a></div>
                                </div>
                            </div>
                            <div class="image-small">
                                <div class="bg-metaverse" style="background-image: url({{asset("assets/guest/imgs/page/home/metaverse.png")}});">
                                    <h3 class="mb-10 font-32">Metaverse</h3>
                                    <p class="font-16">The Future of<br class="d-none d-lg-block"> Creativity</p>
                                    <div class="mt-15"><a class="btn btn-link-brand-2 btn-arrow-brand-2"
                                                          href="{{ route('shop') }}">learn more</a></div>
                                </div>
                            </div>
                        </div>
                        <div class="image-gallery">
                            <div class="image-small">
                                <div class="bg-electronic" style="background-image: url({{asset("assets/guest/imgs/page/home/electronic.png")}});">
                                    <h3 class="font-32">Electronic</h3>
                                    <p class="font-16 color-brand-3">Hot devices, Latest trending</p>
                                </div>
                            </div>
                            <div class="image-big">
                                <div class="bg-phone" style="background-image: url({{asset("assets/guest/imgs/page/home/phone.png")}});">
                                    <h3 class="font-33 mb-15">Super discount for your first purchase</h3>
                                    <p class="font-18">Use discount code in checkout page.</p>
                                    <div class="mt-25"><a class="btn btn-brand-2 btn-arrow-right"
                                                          href="{{ route('shop') }}">Shop Now</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-box mt-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="head-main">
                            <h3 class="mb-5">Most Viewed Products</h3>
                            <p class="font-base color-gray-500">Special products in this month.</p>
                        </div>
                        <div class="box-swiper">
                            <div class="swiper-container swiper-group-1">
                                <div class="swiper-wrapper pt-5">
                                    <div class="swiper-slide">
                                        <div class="row">
                                            @foreach($mostViewedProducts as $product)
                                            <div class="col-lg-6 col-md-6 col-sm-12">

                                                <div class="card-grid-style-2">
                                                    <div class="image-box"><a href="{{ route('item') }}"><img
                                                                src="{{asset($product->main_image_url)}}"
                                                                alt="Ecom"></a></div>
                                                    <div class="info-right">
                                                        <a class="color-brand-3 font-sm-bold" href="{{ route('product', ['productReference' => $product->reference]) }}">{{ $product->title }}</a>
                                                        <div class="rating">
                                                            @for($count = 0; $count < $product->current_rating; $count++)

                                                            <img src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom">
                                                            @endfor
                                                        </div>
                                                        <div class="price-info"><strong
                                                                class="font-lg-bold color-brand-3 price-main">N{{ number_format($product->price) }}</strong></div>
                                                    </div>
                                                </div>

                                            </div>
                                            @endforeach

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="banner-right text-center" ><span class="text-no">No.9</span>
                            <h5 class="text-main mt-20">Sensitive Touch<br class="d-none d-lg-block">without fingerprint
                            </h5>
                            <p class="text-desc mt-15">Smooth handle and accurate click</p>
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
                            <div class="icon-left"><img src="{{asset("assets/guest/imgs/page/home/template/delivery.svg")}}"
                                                        alt="Ecom"></div>
                            <div class="info-right">
                                <h5 class="font-lg-bold color-gray-100">Free Delivery</h5>
                                <p class="font-sm color-gray-500">From all orders over $10</p>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="item-list">
                            <div class="icon-left"><img src="{{asset("assets/guest/imgs/page/home/template/support.svg")}}"
                                                        alt="Ecom"></div>
                            <div class="info-right">
                                <h5 class="font-lg-bold color-gray-100">Support 24/7</h5>
                                <p class="font-sm color-gray-500">Shop with an expert</p>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="item-list">
                            <div class="icon-left"><img src="{{asset("assets/guest/imgs/page/home/template/voucher.svg")}}"
                                                        alt="Ecom"></div>
                            <div class="info-right">
                                <h5 class="font-lg-bold color-gray-100">Gift voucher</h5>
                                <p class="font-sm color-gray-500">Refer a friend</p>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="item-list">
                            <div class="icon-left"><img src="{{asset("assets/guest/imgs/page/home/template/secure.svg")}}"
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
                            <form class="form-newsletter" action="{{ route('newsletter.subscribe') }}" method="POST">
                                @csrf
                                <input class="input-newsletter font-xs" value="" name="email" placeholder="Your email Address">
                                <button class="btn btn-brand-2">Sign Up</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
                                                src="{{asset("assets/guest/imgs/template/icons/star.svg")}}" alt="Ecom"><span
                                                class="font-xs color-gray-500 font-medium"> (65 reviews)</span></div>
                                    </div>
                                    <div class="border-bottom pt-10 mb-20"></div>
                                    <div class="box-product-price">
                                        <h3 class="color-brand-3 price-main d-inline-block mr-10">$2856.3</h3><span
                                            class="color-gray-500 price-line font-xl line-througt">$3225.6</span>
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
                                        <p class="font-sm color-gray-900">Color:<span class="color-brand-2 nameColor">Pink Gold</span>
                                        </p>
                                        <ul class="list-colors">
                                            <li class="disabled"><img
                                                    src="assets/guest/imgs/page/product/img-gallery-1.jpg" alt="Ecom"
                                                    title="Pink"></li>
                                            <li><img src="assets/guest/imgs/page/product/img-gallery-2.jpg" alt="Ecom"
                                                     title="Gold"></li>
                                            <li><img src="assets/guest/imgs/page/product/img-gallery-3.jpg" alt="Ecom"
                                                     title="Pink Gold"></li>
                                            <li><img src="assets/guest/imgs/page/product/img-gallery-4.jpg" alt="Ecom"
                                                     title="Silver"></li>
                                            <li class="active"><img
                                                    src="assets/guest/imgs/page/product/img-gallery-5.jpg" alt="Ecom"
                                                    title="Pink Gold"></li>
                                            <li class="disabled"><img
                                                    src="assets/guest/imgs/page/product/img-gallery-6.jpg" alt="Ecom"
                                                    title="Black"></li>
                                            <li class="disabled"><img
                                                    src="assets/guest/imgs/page/product/img-gallery-7.jpg" alt="Ecom"
                                                    title="Red"></li>
                                        </ul>
                                    </div>
                                    <div class="box-product-style-size mt-10">
                                        <div class="row">
                                            <div class="col-lg-12 mb-10">
                                                <p class="font-sm color-gray-900">Style:<span
                                                        class="color-brand-2 nameStyle">S22</span></p>
                                                <ul class="list-styles">
                                                    <li class="disabled" title="S22 Ultra">S22 Ultra</li>
                                                    <li class="active" title="S22">S22</li>
                                                    <li title="S22 + Standing Cover">S22 + Standing Cover</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-12 mb-10">
                                                <p class="font-sm color-gray-900">Size:<span
                                                        class="color-brand-2 nameSize">512GB</span></p>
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
                                                <input class="font-xl color-brand-3" type="text" value="1"><span
                                                    class="minus-cart"></span><span class="plus-cart"></span>
                                            </div>
                                            <div class="button-buy"><a class="btn btn-cart" href="shop-cart.html">Add to
                                                    cart</a><a class="btn btn-buy" href="shop-checkout.html">Buy now</a>
                                            </div>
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
