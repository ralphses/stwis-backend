@php
    use App\Models\ProductCategory;
        $categories = ProductCategory::all(['reference', 'name'])
@endphp

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="msapplication-TileColor" content="#0E0E0E">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="template-color" content="#0E0E0E">
    <meta name="description" content="Welcome to Stwis Enterprise – Your Gateway to Innovative Tech Solutions!">
    <meta name="keywords" content="Stwis Enterprise, tech solutions, innovative technology, Lafia, Nigeria">
    <meta name="author" content="Stwis Enterprise">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/guest/imgs/template/favicon.ico') }}">
    <link href="{{ asset('assets/guest/css/style.css?v=3.0.0') }}" rel="stylesheet">

    <title>Stwis Enterprise - Innovative Tech Solutions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>

<body>
<div id="preloader-active">
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="preloader-inner position-relative">
            <div class="preloader-dots"></div>
        </div>
    </div>
</div>
</div>

<header class="header sticky-bar">
    <div class="container">
        <div class="main-header">
            <div class="header-left">
                <div class="header-logo"><a class="d-flex" href="{{route("home")}}"><img alt="Ecom"
                                                                                         src="{{ asset("assets/guest/imgs/template/logo-light.png") }}"></a>
                </div>
                <div class="header-search">
                    <div class="box-header-search">
                        <form class="form-search" method="GET" action="{{ route('shop') }}">
                            <div class="box-category">
                                <select class="select-active select2-hidden-accessible" name="categories[]">
                                    <option value="">All categories</option>
                                   @foreach($categories as $category)
                                    <option value="{{ $category->reference }}">{{ $category->name }}</option>
                                   @endforeach
                                </select>
                            </div>
                            <div class="box-keysearch">
                                <input class="form-control font-xs" type="text" value="" placeholder="Search for items" name="keyword">
                            </div>
                        </form>
                    </div>
                </div>
                <div class="header-nav">
                    <nav class="nav-main-menu d-none d-xl-block">
                        <ul class="main-menu">
                            <li><a class="active" href="{{route("home")}}">Home</a></li>
                            <li><a href="{{ route('shop') }}">Shop Now</a></li>
                            <li><a href="{{ route("dashboard.partners.create") }}">Become a Partner</a></li>
                            <li><a href="#">Get in Touch</a></li>
                        </ul>
                    </nav>
                    <div class="burger-icon burger-icon-white"><span class="burger-icon-top"></span><span
                            class="burger-icon-mid"></span><span class="burger-icon-bottom"></span></div>
                </div>
                <div class="header-shop">

                    <a class="font-lg icon-list" href="https://wa.me/1234567890" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                    </a>

                    <div class="d-inline-block box-dropdown-cart"><span
                            class="font-lg icon-list icon-cart"><span>Cart</span><span
                                class="number-item font-xs">2</span></span>
                        <div class="dropdown-cart">
                            <div class="item-cart mb-20">
                                <div class="cart-image"><img
                                        src="{{ asset("assets/guest/imgs/page/homepage1/imgsp5.png") }}" alt="Ecom">
                                </div>
                                <div class="cart-info"><a class="font-sm-bold color-brand-3"
                                                          href="shop-single-product.html">2022 Apple iMac with Retina 5K
                                        Display 8GB RAM, 256GB SSD</a>
                                    <p><span class="color-brand-2 font-sm-bold">1 x $2856.4</span></p>
                                </div>
                            </div>

                            <div class="border-bottom pt-0 mb-15"></div>
                            <div class="cart-total">
                                <div class="row">
                                    <div class="col-6 text-start"><span class="font-md-bold color-brand-3">Total</span>
                                    </div>
                                    <div class="col-6"><span class="font-md-bold color-brand-1">$2586.3</span></div>
                                </div>
                                <div class="row mt-15">
                                    <div class="col-6 text-start"><a class="btn btn-cart w-auto" href="shop-cart.html">View
                                            cart</a></div>
                                    <div class="col-6"><a class="btn btn-buy w-auto"
                                                          href="shop-checkout.html">Checkout</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="mobile-header-active mobile-header-wrapper-style perfect-scrollbar">
    <div class="mobile-header-wrapper-inner">
        <div class="mobile-header-content-area">
            <div class="mobile-logo"><a class="d-flex" href="index.html"><img alt="Ecom"
                                                                              src="assets/guest/imgs/template/logo.svg"></a>
            </div>
            <div class="perfect-scroll">
                <div class="mobile-menu-wrap mobile-header-border">
                    <nav class="mt-15">
                        <ul class="mobile-menu font-heading">
                            <li><a class="active" href="{{route("home")}}">Home</a></li>
                            <li><a href="#">Shop Now</a></li>
                            <li><a href="#">Become a Partner</a></li>
                            <li><a href="#">Get in Touch</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="mobile-account">
                    <div class="mobile-header-top">
                        <div class="user-account"><a href="page-account.html"><img
                                    src="assets/guest/imgs/template/ava_1.png" alt="Ecom"></a>
                            <div class="content">
                                <h6 class="user-name">Hello<span class="text-brand"> Steven !</span></h6>
                                <p class="font-xs text-muted">You have 3 new messages</p>
                            </div>
                        </div>
                    </div>
                    <ul class="mobile-menu">
                        <li><a href="page-account.html">My Account</a></li>
                        <li><a href="page-account.html">Order Tracking</a></li>
                        <li><a href="page-account.html">My Orders</a></li>
                        <li><a href="page-account.html">My Wishlist</a></li>
                        <li><a href="page-account.html">Setting</a></li>
                        <li><a href="page-login.html">Sign out</a></li>
                    </ul>
                </div>
                <div class="mobile-banner">
                    <div class="bg-5 block-iphone"><span class="color-brand-3 font-sm-lh32">Starting from $899</span>
                        <h3 class="font-xl mb-10">iPhone 12 Pro 128Gb</h3>
                        <p class="font-base color-brand-3 mb-10">Special Sale</p><a class="btn btn-arrow"
                                                                                    href="shop-grid.html">learn more</a>
                    </div>
                </div>
                <div class="site-copyright color-gray-400 mt-30">Copyright 2022 &copy; Ecom - Marketplace Template.<br>Designed
                    by<a href="http://alithemes.com" target="_blank">&nbsp; AliThemes</a></div>
            </div>
        </div>
    </div>
</div>

<div class="sidebar-left">
    <a class="btn btn-open" href="#"></a>
    <ul class="menu-icons hidden">
        <li><a href="javascript:void(0)"><img src="{{ asset('assets/guest/imgs/template/monitor.svg') }}"
                                              alt="Ecom"></a></li>
        <li><a href="javascript:void(0)"><img src="{{ asset('assets/guest/imgs/template/mobile.svg') }}" alt="Ecom"></a>
        </li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/game.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/clock.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/airpod.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/airpods.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/mouse.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/music-play.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/bluetooth.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/clound.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/electricity.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/cpu.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/devices.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/driver.svg') }}" alt="Ecom"></a></li>
        <li><a href="#"><img src="{{ asset('assets/guest/imgs/template/lamp.svg') }}" alt="Ecom"></a></li>
    </ul>

    <ul class="menu-texts menu-close">
        <li class="has-children">
            <a href="shop-grid-2.html">
            <span class="img-link">
                <img src="{{ asset('assets/guest/imgs/template/monitor.svg') }}" alt="Ecom">
            </span>
                <span class="text-link">Computers &amp; Accessories</span>
            </a>
            <ul class="sub-menu">
                <li><a href="shop-grid.html">Computer Accessories</a></li>
                <li><a href="shop-grid.html">Computer Cases</a></li>
                <li><a href="shop-grid.html">Laptop</a></li>
                <li><a href="shop-grid.html">HDD</a></li>
                <li><a href="shop-grid.html">RAM</a></li>
                <li><a href="shop-grid.html">Headphone</a></li>
            </ul>
        </li>
        <li class="has-children">
            <a href="#">
            <span class="img-link">
                <img src="{{ asset('assets/guest/imgs/template/mobile.svg') }}" alt="Ecom">
            </span>
                <span class="text-link">Cell Phones</span>
            </a>
            <ul class="sub-menu">
                <li><a href="shop-grid.html">Phone Accessories</a></li>
                <li><a href="shop-grid.html">Phone Cases</a></li>
                <li><a href="shop-grid.html">Postpaid Phones</a></li>
                <li><a href="shop-grid.html">Unlocked Phones</a></li>
                <li><a href="shop-grid.html">Prepaid Phones</a></li>
                <li><a href="shop-grid.html">Prepaid Plans</a></li>
                <li><a href="shop-grid.html">Refurbished Phones</a></li>
                <li><a href="shop-grid.html">Straight Talk</a></li>
                <li><a href="shop-grid.html">iPhone</a></li>
                <li><a href="shop-grid.html">Samsung Galaxy</a></li>
            </ul>
        </li>
        <li class="has-children">
            <a href="shop-grid.html">
            <span class="img-link">
                <img src="{{ asset('assets/guest/imgs/template/game.svg') }}" alt="Ecom">
            </span>
                <span class="text-link">Gaming Gadgets</span>
            </a>
            <ul class="sub-menu">
                <li><a href="shop-grid.html">Wireless Routers</a></li>
                <li><a href="shop-grid.html">Cool New Gadgets</a></li>
                <li><a href="shop-grid.html">Tech and Gadgets</a></li>
                <li><a href="shop-grid.html">Geek Gifts and Gadgets</a></li>
                <li><a href="shop-grid.html">Xbox Accessories</a></li>
                <li><a href="shop-grid.html">PlayStation Accessories</a></li>
            </ul>
        </li>
        <li class="has-children">
            <a href="shop-grid.html">
            <span class="img-link">
                <img src="{{ asset('assets/guest/imgs/template/clock.svg') }}" alt="Ecom">
            </span>
                <span class="text-link">Smart Watches</span>
            </a>
            <ul class="sub-menu">
                <li><a href="shop-grid.html">Smart Watches</a></li>
                <li><a href="shop-grid.html">Fashion Smart Watches</a></li>
                <li><a href="shop-grid.html">Smart Bracelets</a></li>
                <li><a href="shop-grid.html">Pocket Watches</a></li>
                <li><a href="shop-grid.html">Smart Rings</a></li>
                <li><a href="shop-grid.html">Other Watches</a></li>
            </ul>
        </li>
        <!-- Repeat the same pattern for other list items -->
    </ul>

</div>

<div class="mobile-header-active mobile-header-wrapper-style perfect-scrollbar">
    <div class="mobile-header-wrapper-inner">
        <div class="mobile-header-content-area">
            <div class="mobile-logo"><a class="d-flex" href="index.html"><img alt="Ecom"
                                                                              src="assets/guest/imgs/template/logo.svg"></a>
            </div>
            <div class="perfect-scroll">
                <div class="mobile-menu-wrap mobile-header-border">
                    <nav class="mt-15">
                        <ul class="mobile-menu font-heading">
                            <li><a class="active" href="{{route("home")}}">Home</a></li>
                            <li><a href="#">Shop Now</a></li>
                            <li><a href="#">Become a Partner</a></li>
                            <li><a href="#">Get in Touch</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="mobile-account">
                    <div class="mobile-header-top">
                        <div class="user-account"><a href="page-account.html"><img
                                    src="assets/guest/imgs/template/ava_1.png" alt="Ecom"></a>
                            <div class="content">
                                <h6 class="user-name">Hello<span class="text-brand"> Steven !</span></h6>
                                <p class="font-xs text-muted">You have 3 new messages</p>
                            </div>
                        </div>
                    </div>
                    <ul class="mobile-menu">
                        <li><a href="page-account.html">My Account</a></li>
                        <li><a href="page-account.html">Order Tracking</a></li>
                        <li><a href="page-account.html">My Orders</a></li>
                        <li><a href="page-account.html">My Wishlist</a></li>
                        <li><a href="page-account.html">Setting</a></li>
                        <li><a href="page-login.html">Sign out</a></li>
                    </ul>
                </div>
                <div class="mobile-banner">
                    <div class="bg-5 block-iphone"><span class="color-brand-3 font-sm-lh32">Starting from $899</span>
                        <h3 class="font-xl mb-10">iPhone 12 Pro 128Gb</h3>
                        <p class="font-base color-brand-3 mb-10">Special Sale</p><a class="btn btn-arrow"
                                                                                    href="shop-grid.html">learn more</a>
                    </div>
                </div>
                <div class="site-copyright color-gray-400 mt-30">Copyright 2022 &copy; Ecom - Marketplace Template.<br>Designed
                    by<a href="http://alithemes.com" target="_blank">&nbsp; AliThemes</a></div>
            </div>
        </div>
    </div>
</div>

{{ $slot }}
<footer class="footer">
    <div class="footer-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-30">
                    <h4 class="mb-30 color-gray-1000">Contact Us</h4>
                    <div class="font-md mb-20 color-gray-900"><strong class="font-md-bold">Address:</strong> 502 New
                        Design Str, Lafia, Nasarawa State, Nigeria
                    </div>
                    <div class="font-md mb-20 color-gray-900"><strong class="font-md-bold">Phone:</strong> (+234)
                        123-456-789
                    </div>
                    <div class="font-md mb-20 color-gray-900"><strong class="font-md-bold">E-mail:</strong>
                        contact@stwisenterprise.com
                    </div>
                    <div class="font-md mb-20 color-gray-900"><strong class="font-md-bold">Hours:</strong> 8:00 - 17:00,
                        Mon - Fri
                    </div>
                    <div class="mt-30">
                        <a class="icon-socials icon-facebook" href="#"></a>
                        <a class="icon-socials icon-instagram" href="#"></a>
                        <a class="icon-socials icon-twitter" href="#"></a>
                        <a class="icon-socials icon-linkedin" href="#"></a>
                    </div>
                </div>

                <div class="col-lg-4 mb-30">
                    <h4 class="mb-30 color-gray-1000">About Stwis Enterprise</h4>
                    <p class="font-md color-gray-900">With over a decade of dedicated service, Stwis Enterprise stands
                        as a stalwart in the tech industry, offering cutting-edge solutions that cater to the diverse
                        needs of our clients.</p>
                </div>

                <div class="col-lg-4 mb-30">
                    <h4 class="mb-30 color-gray-1000">Get in Touch</h4>
                    <p class="font-md color-gray-900">Have questions or need support? Reach out to us and our team will
                        be happy to assist you.</p>
                    <a href="page-contact.html" class="btn btn-primary">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</footer>


<script src="{{ asset('assets/guest/js/vendors/modernizr-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/jquery-migrate-3.3.0.min.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/waypoints.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/wow.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/magnific-popup.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/select2.min.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/isotope.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/scrollup.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/noUISlider.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/slider.js') }}"></script>
<!-- Count down -->
<script src="{{ asset('assets/guest/js/vendors/counterup.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/jquery.countdown.min.js') }}"></script>
<!-- Count down -->
<script src="{{ asset('assets/guest/js/vendors/jquery.elevatezoom.js') }}"></script>
<script src="{{ asset('assets/guest/js/vendors/slick.js') }}"></script>
<script src="{{ asset('assets/guest/js/main.js?v=3.0.0') }}"></script>
<script src="{{ asset('assets/guest/js/shop.js?v=1.2.1') }}"></script>

</body>
</html>
