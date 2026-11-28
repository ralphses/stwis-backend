@php use App\Models\User; @endphp
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Welcome to Stwis Enterprise – Your Gateway to Innovative Tech Solutions!">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta property="og:title" content="Stwis Enterprise - Innovative Tech Solutions">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.stwisenterprise.com">
    <meta property="og:image" content="{{ asset('assets/guest/imgs/template/logo.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/guest/imgs/template/favicon.ico') }}">
    <link href="{{ asset('assets/app/css/style.css?v=1.0.0') }}" rel="stylesheet">
    <title>Stwis Enterprise - Innovative Tech Solutions</title>
</head>

<body>
<div class="screen-overlay"></div>
<aside class="navbar-aside" id="offcanvas_aside">
    <div class="aside-top"><a class="brand-wrap" href="{{ route("home") }}">
            <img class="logo" src="{{ asset("assets/app/imgs/theme/logo-light.png") }}" alt="Evara Dashboard"></a>
        <div>
            <button class="btn btn-icon btn-aside-minimize"><i class="text-muted material-icons md-menu_open"></i>
            </button>
        </div>
    </div>
    <nav>
        <ul class="menu-aside">
            <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route('dashboard') }}">
                    <i class="icon material-icons md-home"></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('dashboard.orders') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route("dashboard.orders") }}">
                    <i class="icon material-icons md-shopping_cart"></i>
                    <span class="text">Orders</span>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('dashboard.transactions') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route("dashboard.transactions") }}">
                    <i class="icon material-icons md-monetization_on"></i>
                    <span class="text">Transactions</span>
                </a>
            </li>
            @can('isCustomer', User::class)
                <li class="menu-item {{ request()->routeIs('dashboard.partners.create') ? 'active' : '' }}">
                    <a class="menu-link" href="{{ route('dashboard.partners.create') }}">
                        <i class="icon material-icons md-store"></i>
                        <span class="text">Become a Partner</span>
                    </a>
                </li>
            @endcan
            @canany(['isAdmin', 'isPartner', 'isSuperAdmin'], User::class)
                <li class="menu-item {{ request()->routeIs('dashboard.products') ? 'active' : '' }}">
                    <a class="menu-link" href="{{ route('dashboard.products') }}">
                        <i class="icon material-icons md-shopping_bag"></i>
                        <span class="text">Products</span>
                    </a>
                </li>
            @endcanany

            @canany(['isSuperAdmin'], User::class)
                <li class="menu-item {{ request()->routeIs('dashboard.products.category') ? 'active' : '' }}">
                    <a class="menu-link" href="{{ route("dashboard.products.category") }}">
                        <i class="icon material-icons md-category"></i>
                        <span class="text">Product Categories</span>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('dashboard.coupons') ? 'active' : '' }}">
                    <a class="menu-link" href="{{ route("dashboard.coupons") }}">
                        <i class="icon material-icons md-local_offer"></i>
                        <span class="text">Coupons</span>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('dashboard.users', ['role' => 'partner']) && request()->route('role') === 'partner' ? 'active' : '' }}">
                    <a class="menu-link" href="{{ route('dashboard.users', ['role' => 'partner']) }}">
                        <i class="icon material-icons md-store"></i>
                        <span class="text">Partners</span>
                    </a>
                </li>
            @endcanany
            @canany(['isAdmin', 'isSuperAdmin'], User::class)

            <li class="menu-item {{ request()->routeIs('dashboard.users', ['role' => 'customer']) && request()->route('role') === 'customer' ? 'active' : '' }}">
                    <a class="menu-link" href="{{ route('dashboard.users', ['role' => 'customer']) }}">
                        <i class="icon material-icons md-verified_user"></i>
                        <span class="text">Customers</span>
                    </a>
                </li>
            @endcanany
            @canany(['isSuperAdmin'], User::class)

                <li class="menu-item {{ request()->routeIs('dashboard.users', ['role' => 'admin']) && request()->route('role') === 'admin' ? 'active' : '' }}">
                    <a class="menu-link" href="{{ route('dashboard.users', ['role' => 'admin']) }}">
                        <i class="icon material-icons md-lock"></i>
                        <span class="text">Administrators</span>
                    </a>
                </li>


                <li class="menu-item {{ request()->routeIs('dashboard.reviews') ? 'active' : '' }}">
                    <a class="menu-link" href="{{ route("dashboard.reviews") }}">
                        <i class="icon material-icons md-comment"></i>
                        <span class="text">Reviews</span>
                    </a>
                </li>
            @endcanany

        </ul>
        <hr>
        <ul class="menu-aside">
            <li class="menu-item {{ request()->routeIs('dashboard.settings.account') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route("dashboard.settings.account") }}">
                    <i class="icon material-icons md-settings"></i>
                    <span class="text">Settings</span>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('dashboard.support.create') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route("dashboard.support.create") }}">
                    <i class="icon material-icons md-phone"></i>
                    <span class="text">Support</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

<main class="main-wrap">

    <header class="main-header navbar">
        <div class="col-search">
            <form class="searchform">
                <div class="input-group">
                    <input class="form-control" list="search_terms" type="text" placeholder="Search term">
                    <button class="btn btn-light bg" type="button"><i class="material-icons md-search"></i></button>
                </div>
                <datalist id="search_terms">
                    <option value="Products"></option>
                    <option value="New orders"></option>
                    <option value="Apple iphone"></option>
                    <option value="Ahmed Hassan"></option>
                </datalist>
            </form>
        </div>
        <div class="col-nav">
            <button class="btn btn-icon btn-mobile me-auto" data-trigger="#offcanvas_aside">
                <i class="material-icons md-apps"></i>
            </button>
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link btn-icon" href="#">
                        <i class="material-icons md-notifications animation-shake"></i>
                        <span class="badge rounded-pill">3</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn-icon darkmode" href="#">
                        <i class="material-icons md-nights_stay"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="requestfullscreen nav-link btn-icon" href="#">
                        <i class="material-icons md-cast"></i>
                    </a>
                </li>

                <li class="dropdown nav-item">
                    <a class="dropdown-toggle" id="dropdownAccount" data-bs-toggle="dropdown" href="#"
                       aria-expanded="false">
                        <img class="img-xs rounded-circle" src="{{ asset("assets/app/imgs/people/avatar2.jpg") }}"
                             alt="User">
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownAccount">
                        <a class="dropdown-item" href="{{ route('dashboard.settings.account') }}">
                            <i class="material-icons md-settings"></i>Account Settings
                        </a>
                        <a class="dropdown-item" href="{{ route('dashboard.support') }}">
                            <i class="material-icons md-help_outline"></i>Help center
                        </a>
                        <div class="dropdown-divider"></div>

                        <!-- Logout Form -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="material-icons md-exit_to_app"></i>Logout
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </div>

    </header>

    {{ $slot }}

</main>
<footer class="font-xs bg-light text-dark">
    <div class="container">
        <div class="row mt-3">
            <div class="col-12 text-center">
                <small class="text-muted">Powered by Stwis Enterprise Technology.</small>
            </div>
        </div>
    </div>
</footer>


<script src="{{ asset('assets/app/js/vendors/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/app/js/vendors/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/app/js/vendors/select2.min.js') }}"></script>
<script src="{{ asset('assets/app/js/vendors/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/app/js/vendors/jquery.fullscreen.min.js') }}"></script>
<script src="{{ asset('assets/app/js/vendors/chart.js') }}"></script>
<script src="{{ asset('assets/app/js/main.js?v=1.0.0') }}"></script>
<script src="{{ asset('assets/app/js/custom-chart.js') }}" type="text/javascript"></script>

</body>
</html>
