<!--Top Header-->
<div class="top-header">
    <div class="container-fluid">
        <div class="row">

            <!-- Phone -->
            <div class="col-10 col-sm-8 col-md-5 col-lg-4">
                <p class="phone-no"><i class="anm anm-phone-s"></i> +212 677 082656</p>
            </div>

            <!-- Middle Text -->
            <div class="col-sm-4 col-md-4 col-lg-4 d-none d-md-block d-lg-block">
                <div class="text-center">
                    <p class="top-header_middle-text">Global Express Delivery</p>
                </div>
            </div>

            <!-- User Menu -->
            <div class="col-2 col-sm-4 col-md-3 col-lg-4 text-right">
                <span class="user-menu d-block d-lg-none"><i class="anm anm-user-al" aria-hidden="true"></i></span>
                <ul class="customer-links list-inline">

                    @guest
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Create Account</a></li>
                    @endguest

                    @auth
                        @if(Auth::user()->type === 'buyer')
                            <li><a href="{{ route('wishlists.index') }}">Wishlist</a></li>
                        @endif

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                 this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </li>

                        <li>
                            @if(Auth::user()->type === 'seller' || Auth::user()->type !== 'admin')
                                {{ Auth::user()->name }}
                            @elseif(Auth::user()->type === 'admin')
                                Admin
                            @endif
                        </li>
                    @endauth

                </ul>
            </div>

        </div>
    </div>
</div>
<!--End Top Header-->

<!--Header-->
@auth
<div class="header-wrap animated d-flex">
    <div class="container-fluid">
        <div class="row align-items-center">

            <!-- Desktop Logo -->
            <div class="logo col-md-2 col-lg-2 d-none d-lg-block">
                <a href="{{ route('home') }}">
                    <img src="assets/images/logo.png" style="width:100px; height:75px;" />
                </a>
            </div>

            <!-- Menu -->
            <div class="col-2 col-sm-3 col-md-3 col-lg-8">
                <div class="d-block d-lg-none">
                    <button type="button" class="btn--link site-header__menu js-mobile-nav-toggle mobile-nav--open">
                        <i class="icon anm anm-times-l"></i>
                        <i class="anm anm-bars-r"></i>
                    </button>
                </div>

                <!-- Desktop Menu -->
                <nav class="grid__item" id="AccessibleNav" role="navigation">
                    <ul id="siteNav" class="site-nav medium center hidearrow">

                        <li class="lvl1 parent megamenu">
                            <a href="{{ route('home') }}">Home <i class="anm anm-angle-down-l"></i></a>
                        </li>

                        @if(auth()->user()->type === 'buyer')
                        <li class="lvl1 parent megamenu">
                            <a href="{{ route('products.index') }}">Shop <i class="anm anm-angle-down-l"></i></a>
                        </li>
                        @endif

                        @if(auth()->user()->type === 'seller')
                        <li class="lvl1 parent dropdown">
                            <a href="{{ route('categories.index') }}">Products <i class="anm anm-angle-down-l"></i></a>
                        </li>
                        @endif

                        @if(auth()->user()->type !== 'admin')
                        <li class="lvl1 parent dropdown">
                            <a href="#">Pages <i class="anm anm-angle-down-l"></i></a>
                            <ul class="dropdown">
                                <li><a href="{{ route('compares.index') }}" class="site-nav">Compare Product</a></li>
                                <li><a href="{{ route('checkouts.index') }}" class="site-nav">Checkout</a></li>
                                <li><a href="#" class="site-nav">About Us <span class="lbl nm_label1">New</span></a></li>
                                <li><a href="{{ route('contacts.create') }}" class="site-nav">Contact Us</a></li>
                                <li><a href="#" class="site-nav">FAQs</a></li>
                            </ul>
                        </li>
                        @endif

                        <li class="lvl1 parent dropdown">
                            <a href="{{ route('blogs.index') }}">Blog <i class="anm anm-angle-down-l"></i></a>
                        </li>

                        @if(auth()->user()->type === 'buyer')
                        <li class="lvl1"><a href="{{ route('checkouts.index') }}"><b>Buy Now!</b></a></li>
                        @endif

                        @if(auth()->user()->type === 'admin')
                        <li class="lvl1 parent dropdown"><a href="{{ route('categories.index') }}">Categories <i class="anm anm-angle-down-l"></i></a></li>
                        <li class="lvl1 parent dropdown"><a href="{{ route('users.index') }}">Users <i class="anm anm-angle-down-l"></i></a></li>
                        <li class="lvl1 parent dropdown"><a href="{{ route('orders.index') }}">Orders <i class="anm anm-angle-down-l"></i></a></li>
                        @endif

                    </ul>
                </nav>
                <!--End Desktop Menu-->
            </div>

            <!-- Mobile Logo -->
            <div class="col-6 col-sm-6 col-md-6 col-lg-2 d-block d-lg-none mobile-logo">
                <div class="logo">
                    <a href="index.html">
                        <img src="assets/images/logo.png" alt="Belle Multipurpose Html Template" title="Belle Multipurpose Html Template" />
                    </a>
                </div>
            </div>

            <!-- Cart / Messages / Admin Links -->
            <div class="col-4 col-sm-3 col-md-3 col-lg-2">

                @if(auth()->user()->type === 'buyer')
                <div class="site-cart">
                    <a href="#;" class="site-header__cart" title="Cart">
                        <i class="icon anm anm-bag-l"></i>
                    </a>
                    <!-- Minicart Popup -->
                    <div id="header-cart" class="block block-cart">
                        <div class="total">
                            <div class="buttonSet text-center">
                                <a href="{{ route('carts.index') }}" class="btn btn-secondary btn--small">View Cart</a>
                                <a href="{{ route('checkouts.index') }}" class="btn btn-secondary btn--small">Checkout</a>
                            </div>
                        </div>
                    </div>
                    <!-- End Minicart Popup -->
                </div>
                @endif

                @if(auth()->user()->type === 'seller')
                <div class="site-cart">
                    <a href="#;" class="site-header__cart" title="Cart">
                        <i class="icon anm anm-comment-l"></i>
                    </a>
                    <div id="header-cart" class="block block-cart">
                        <div class="total">
                            <div class="buttonSet text-center">
                                <a href="{{ route('inquiries.index') }}" class="btn btn-secondary btn--small">Questions</a>
                                <a href="{{ route('reviews.index') }}" class="btn btn-secondary btn--small">Reviews</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if(auth()->user()->type === 'admin')
                <div class="site-cart">
                    <a href="{{ route('contacts.index') }}" class="" title="Cart">
                        <i class="icon anm anm-comment-l fa-2x"></i>
                    </a>
                </div>
                @endif

                <!-- Search -->
                <div class="site-header__search">
                    <a href="{{ route('blogs.index') }}" class="search-trigger">
                        <i class="icon anm anm-search-l"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endauth
<!--End Header-->
