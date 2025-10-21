@extends('layouts.myapp')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!--Body Content-->
<div id="page-content">

    <!-- Home Slider -->
    <div class="slideshow slideshow-wrapper pb-section sliderFull">
        <div class="home-slideshow">
            @foreach([
                ['img'=>'belle-banner1.jpg','title'=>'Shop Our New Collection','subtitle'=>'From Hight to low, classic or modern. We have you covered'],
                ['img'=>'belle-banner2.jpg','title'=>'Summer Bikini Collection','subtitle'=>'Save up to 50% off this weekend only']
            ] as $index => $slide)
            <div class="slide">
                <div class="blur-up lazyload bg-size">
                    <img class="blur-up lazyload bg-img" data-src="assets/images/slideshow-banners/{{$slide['img']}}" src="assets/images/slideshow-banners/{{$slide['img']}}" alt="{{$slide['title']}}" title="{{$slide['title']}}" />
                    <div class="slideshow__text-wrap slideshow__overlay classic bottom">
                        <div class="slideshow__text-content bottom">
                            <div class="wrap-caption center">
                                <h2 class="h1 mega-title slideshow__title">{{$slide['title']}}</h2>
                                @if(auth()->user()->type === 'buyer')
                                    <span class="mega-subtitle slideshow__subtitle">{{$slide['subtitle']}}</span>
                                    <a href="{{ route('products.index') }}">
                                        <span class="btn">Shop now</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <!-- End Home Slider -->

    @auth
        @if(auth()->user()->type === 'buyer')
            <!-- New Arrivals Section -->
            <div class="tab-slider-product section">
                <div class="container">
                    <div class="section-header text-center">
                        <h2 class="h2">New Arrivals</h2>
                        <p>Browse the huge variety of our products</p>
                    </div>
                    <div class="tabs-listing">
                        <ul class="tabs clearfix">
                            <li class="active" rel="tab1">Women</li>
                        </ul>
                        <div class="tab_container">
                            <div id="tab1" class="tab_content grid-products">
                                <div class="productSlider">
                                    @foreach($products as $product)
                                        <div class="col-12 item">
                                            <div class="product-image">
                                                <a href="{{ route('products.show', $product->id) }}">
                                                    <img class="primary blur-up lazyload" src="{{ asset($product->images->first()->path) }}" alt="{{ $product->name }}">
                                                    <img class="hover blur-up lazyload" src="{{ asset($product->images->first()->path) }}" alt="{{ $product->name }}">
                                                </a>
                                                <form class="variants add" action="#" onclick="window.location.href='{{ route('products.show',$product->id) }}'" method="post">
                                                    <button class="btn btn-addto-cart" type="button">Select Options</button>
                                                </form>

                                                <div class="button-set">
                                                    <!-- Wishlist -->
                                                    <div class="wishlist-btn">
                                                        <form action="{{ route('wishlists.store') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                            <input type="hidden" name="color_id" value="{{ $color->id ?? '' }}">
                                                            <button class="compare add-to-compare" title="Add to Wishlist">
                                                                <i class="icon anm anm-heart-l"></i>
                                                            </button>
                                                        </form>
                                                    </div>

                                                    <!-- Compare -->
                                                    <div class="compare-btn">
                                                        <form action="{{ route('compares.store') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                            <button class="compare add-to-compare" title="Add to Compare">
                                                                <i class="icon anm anm-random-r"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>

                                            </div>

                                            <!-- Product Details -->
                                            <div class="product-details text-center">
                                                <div class="product-name">
                                                    <a>{{ $product->name }}</a>
                                                </div>
                                                <div class="product-price">
                                                    <span class="price">${{ $product->price }}</span>
                                                </div>

                                                <!-- Color Swatches -->
                                                @if($product->colors->count() > 0)
                                                    <ul class="swatches">
                                                        @foreach($product->colors as $color)
                                                            <li class="swatch medium rounded">
                                                                <img src="{{ asset($color->images->first()->path) }}" alt="{{ $color->name }}" class="color-swatch" data-img="{{ asset($color->images->first()->path) }}">
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End New Arrivals Section -->
        @endif
    @endauth

    @auth
        @if(auth()->user()->type !== 'buyer')
            <!-- Categories Section -->
            <div class="collection-box section">
                <div class="section-header text-center">
                    <h2 class="h2">New Categories</h2>
                </div>
                <div class="container-fluid">
                    <div class="collection-grid">
                        @foreach($categories as $category)
                            <div class="collection-grid-item">
                                <a href="{{ auth()->user()->type === 'admin' ? route('categories.edit',$category->id) : route('categories.show',$category->id) }}" class="collection-grid-item__link">
                                    <img src="{{ asset($category->path) }}" alt="Category" class="blur-up lazyload"/>
                                    <div class="collection-grid-item__title-wrapper">
                                        <h3 class="collection-grid-item__title btn btn--secondary no-border">Jewellery</h3>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- End Categories Section -->
        @endif
    @endauth

    <!-- Logo Slider -->
    <div class="section logo-section">
        <div class="container">
            <div class="logo-bar d-flex justify-content-around flex-wrap">
                @for($i=1; $i<=6; $i++)
                    <div class="logo-bar__item">
                        <img src="assets/images/logo/brandlogo{{$i}}.png" alt="" title="" />
                    </div>
                @endfor
            </div>
        </div>
    </div>
    <!-- End Logo Slider -->

    <!-- Latest Blog -->
    <div class="latest-blog section pt-0">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="h2">Latest From Our Blog</h2>
            </div>
            <div class="row">
                @foreach($blogs as $blog)
                    <div class="col-md-6">
                        <div class="wrap-blog">
                            <a href="{{ route('blogs.show',$blog->id) }}" class="article__grid-image">
                                <img src="{{ asset($blog->path) }}" alt="{{ $blog->title }}" title="{{ $blog->title }}" class="blur-up lazyloaded" height="230" style="border-radius: 15px;"/>
                            </a>
                            <div class="article__grid-meta article__grid-meta--has-image">
                                <div class="wrap-blog-inner">
                                    <h2 class="h3 article__title">
                                        <a href="{{ route('blogs.show',$blog->id) }}">{{ $blog->title }}</a>
                                    </h2>
                                    <span class="article__date">{{ $blog->created_at }}</span>
                                    <div class="rte article__grid-excerpt">
                                        {{ $blog->description }}
                                    </div>
                                    <ul class="list--inline article__meta-buttons">
                                        <li><a href="{{ route('blogs.show',$blog->id) }}">Read more</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- End Latest Blog -->

    <!-- Store Features -->
    <div class="store-feature section">
        <div class="container">
            <ul class="display-table store-info">
                <li class="display-table-cell">
                    <i class="icon anm anm-truck-l"></i>
                    <h5>Free Shipping &amp; Return</h5>
                    <span class="sub-text">Free shipping on all US orders</span>
                </li>
                <li class="display-table-cell">
                    <i class="icon anm anm-dollar-sign-r"></i>
                    <h5>Money Guarantee</h5>
                    <span class="sub-text">30 days money back guarantee</span>
                </li>
                <li class="display-table-cell">
                    <i class="icon anm anm-comments-l"></i>
                    <h5>Online Support</h5>
                    <span class="sub-text">We support online 24/7</span>
                </li>
                <li class="display-table-cell">
                    <i class="icon anm anm-credit-card-front-r"></i>
                    <h5>Secure Payments</h5>
                    <span class="sub-text">All payments are secured and trusted.</span>
                </li>
            </ul>
        </div>
    </div>
    <!-- End Store Features -->

</div>
<!--End Body Content-->

<!-- Color Swatch JS -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const swatches = document.querySelectorAll('.color-swatch');
    swatches.forEach(function(swatch) {
        swatch.addEventListener('click', function() {
            const newImg = this.getAttribute('data-img');
            const productCard = this.closest('.item');
            const mainImg = productCard.querySelector('.product-image .primary');
            const hoverImg = productCard.querySelector('.product-image .hover');
            if(mainImg) mainImg.src = newImg;
            if(hoverImg) hoverImg.src = newImg;
        });
    });
});
</script>

@endsection
