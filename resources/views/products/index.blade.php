@extends('layouts.myapp')

@section('content')

<style>

.swatch-element.unavailable {
    opacity: 0.4;
    cursor: not-allowed;
}

.swatch-element.unavailable label {
    color: #999;
}
.grid-products .row {
    margin-left: 0;
    margin-right: 0;
    width: 100%;
}
/* Conteneur du formulaire */
.search-form {
    position: relative;
    width: 100%;
    max-width: 600px; /* largeur plus grande */
}

.search-form input {
    width: 100%;
    padding: 18px 55px 18px 25px; /* plus de hauteur et plus d’espace pour l’icône */
    border-radius: 50px;
    border: 1px solid #ccc;
    outline: none;
    font-size: 20px; /* texte plus grand */
    transition: all 0.3s;
}

/* Icône dans l'input */
.search-icon {
    position: absolute;
    right: 25px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 22px; /* icône légèrement plus grande */
    color: #007bff;
    pointer-events: none;
}

/* Effet focus sur input */
.search-form input:focus {
    border-color: #007bff;
    box-shadow: 0 0 12px rgba(0,123,255,0.3);
}


</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">



























  <!--Body Content-->
    <div id="content">
    	<!--Collection Banner-->
    	<div class="collection-header">
			<div class="collection-hero">
        		<div class="collection-hero__image"><img class="blur-up lazyload" data-src="assets/images/cat-women.jpg" src="assets/images/cat-women.jpg" alt="Women" title="Women" /></div>
        		
      		</div>
		</div>
        <!--End Collection Banner-->
        
      <div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10">
                	

                    <hr>
                    <div class="toolbar mb-3">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="filters-toolbar-wrapper">
    <div class="col-12 col-sm-12 col-md-12 col-lg-12 main-col">

                    <div class="custom-search">
                        <form action="http://annimexweb.com/search" method="get" class="input-group search-header search" role="search" style="position: relative;">
                            <input class="search-header__input search__input input-group__field" type="search" name="q" placeholder="Search" aria-label="Search" autocomplete="off">
                            <span class="input-group__btn"><button class="btnSearch" type="submit"> <i class="icon anm anm-search-l"></i> </button></span>
                        </form>
                    </div>
        <!-- Barre de recherche centrée avec icône -->
        

        <!-- Optionnel : droite -->
        <div class="col-4 d-flex justify-content-end">
            <!-- filtres ou autres boutons -->
        </div>
    </div>
</div>

                	<div class="productList product-load-more">
                    	<!--Toolbar-->
                        
                    	
                        <!--End Toolbar-->
                        <div class="grid-products grid--view-items">
                            <div class="row">
                             
                                    
                                  @foreach($products as $product)

                                <div class="col-6 col-sm-6 col-md-4 col-lg-3 item">
                                    <!-- start product image -->
                                    <div class="product-image">
                                        <!-- start product image -->
                                         
                                        <a href="{{ route('products.show',$product->id) }}" >
                                            <!-- image -->
                                            <img class="primary blur-up lazyload"  src="{{ asset($product->images->first()->path) }}" alt="{{ $product->name }}"  title="product">
                                            <!-- End image -->
                                            <!-- Hover image -->
                                            <img class="hover blur-up lazyload"  src="{{ asset($product->images->first()->path) }}" alt="{{ $product->name }}" title="product">
                                            <!-- End hover image -->
                                        </a>
                                        <!-- end product image -->

                                        <!-- Start product button -->
                                        <form class="variants add" action="#" onclick="window.location.href='{{ route('products.show',$product->id) }}'"method="post">
                                            <button class="btn btn-addto-cart" type="button">Add To Cart</button>
                                        </form>

                                        <div class="button-set">
                                            <a href="javascript:void(0)" title="Quick View" class="quick-view-popup quick-view" data-toggle="modal" data-target="#content_quickview_{{ $product->id }}"><i class="icon anm anm-search-plus-r"></i></a>
                                             <div class="wishlist-btn">
                                               <form action="{{ route('wishlists.store') }}" method="POST">
                                                   @csrf
                                                @csrf
                                               <input type="hidden" name="product_id" value="{{ $product->id }}">
                                               <input type="hidden" name="color_id" value="{{ $color->id ?? '' }}">

                                                   @php
                                                       $inWishlist = auth()->check() && auth()->user()->wishlists
                                                           ->where('product_id', $product->id)
                                                           ->where('color_id', $color->id ?? null)
                                                           ->count() > 0;
                                                   @endphp

                                                 <button class="compare add-to-compare" title="Add to Wishlist">
                                                 <i class="icon anm anm-heart-l"></i>
                                                </button>
                                               </form>  
                                              </div>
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
                                        <!-- end product button -->
                                    </div>
                                    <!-- end product image -->

                                    <!--start product details -->
                                    <div class="product-details text-center">
                                        <!-- product name -->
                                        <div class="product-name">
                                            <a href="#">{{ $product->name }}</a>
                                        </div>
                                        <!-- End product name -->
                                        <!-- product price -->
                                        <div class="product-price">
                                            <span class="price">${{ $product->price }}</span>
                                        </div>
                                        <!-- End product price -->
                                        
                                        <!-- Variant -->
                                        @if($product->colors->count() > 0)
    
    
    
                                        <ul class="swatches">
                                         @foreach($product->colors as $color)
                                           <li class="swatch medium rounded">
                                            <img src="{{ asset($color->images->first()->path) }}"   alt="{{ $color->name }}" class="color-swatch"  data-img="{{ asset($color->images->first()->path) }}"></li>
                                               @endforeach
                                               
                                               
                                                 </ul>
                          @endif

                                        <!-- End Variant -->
                                    </div>
                                    <!-- End product details -->
                                </div>
                                @endforeach


                            </div>
                        </div>
                    </div>
                    <div class="infinitpaginOuter">
                        <div class="infinitpagin">	
                            <a href="#" class="btn loadMore">Load More</a>
                        </div>
                    </div>
                </div>
                <!--End Main Content-->
                 </div>
        </div>
        
    </div>
    <!--End Body Content-->
    <!--Scoll Top-->
    <span id="site-scroll"><i class="icon anm anm-angle-up-r"></i></span>
    <!--End Scoll Top-->






























@foreach($products as $product)
<!-- Quick View Popup -->
<div class="modal fade quick-view-popup" id="content_quickview_{{ $product->id }}">
    <div id="content_quickview">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">

                    <div id="ProductSection-product-template" class="product-template__container prstyle1">
                        <div class="product-single">

                            <!-- Close Button -->
                            <a href="javascript:void(0)" data-dismiss="modal" class="model-close-btn pull-right" title="close">
                                <span class="icon icon anm anm-times-l"></span>
                            </a>

                            <div class="row">

                                <!-- Product Image -->
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="product-details-img">
                                        <div class="pl-20">
                                            <img id="main-image-{{ $product->id }}"
                                                 class="blur-up lazyload"
                                                 src="{{ asset($product->images->first()->path) }}"
                                                 alt="{{ $product->name }}" />
                                        </div>
                                    </div>
                                </div>
                                <!-- End Product Image -->

                                <!-- Product Details -->
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="product-single__meta">

                                        <h2 class="product-single__title">{{ $product->name }}</h2>

                                        <div class="prInfoRow">
                                            <div class="product-stock">
                                                <span class="instock">In Stock</span>
                                            </div>
                                        </div>

                                        <p class="product-single__price product-single__price-product-template">
                                            <span class="product-price__price product-price__sale product-price__sale--single">
                                                <span id="ProductPrice-product-template">
                                                    <span class="money">${{ $product->price }}</span>
                                                </span>
                                            </span>
                                        </p>

                                        <div class="product-single__description rte">
                                            {{ $product->description }}
                                        </div>

                                        <!-- Add to Cart Form -->
                                        <form method="POST"
                                              action="{{ route('carts.store') }}"
                                              id="product_form_{{ $product->id }}"
                                              class="product-form product-form-product-template hidedropdown"
                                              enctype="multipart/form-data">
                                            @csrf

                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="color_id" id="selected_color_id_{{ $product->id }}" value="">
                                            <input type="hidden" name="size" id="selected_size_{{ $product->id }}" value="">

                                            <!-- Colors -->
                                            <div class="swatch clearfix swatch-0 option1" data-option-index="0">
                                                <div class="product-form__item">

                                                    @foreach($product->colors as $index => $color)
                                                        @php
                                                            $sizesData = $color->sizes->pluck('sizes')->flatten()->toArray();
                                                            $sizesString = implode(',', $sizesData);
                                                        @endphp

                                                        <div data-color="{{ $color->name }}"
                                                             data-sizes="{{ $sizesString }}"
                                                             class="swatch-element color {{ strtolower($color->name) }} available">

                                                            <input class="swatchInput"
                                                                   id="swatch-0-{{ strtolower($color->name) }}-{{ $product->id }}"
                                                                   type="radio"
                                                                   name="option-0-{{ $product->id }}"
                                                                   value="{{ $color->name }}"
                                                                   data-color-id="{{ $color->id }}"
                                                                   {{ $index == 0 ? 'checked' : '' }}>

                                                            <label class="swatchLbl color medium rectangle"
                                                                   for="swatch-0-{{ strtolower($color->name) }}-{{ $product->id }}"
                                                                   data-product-id="{{ $product->id }}"
                                                                   data-img="{{ asset($color->images->first()->path) }}"
                                                                   style="background-image:url({{ asset($color->images->first()->path) }});"
                                                                   title="{{ $color->name }}">
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <!-- End Colors -->

                                            <!-- Sizes -->
                                            <div class="swatch clearfix swatch-1 option2" data-option-index="1">
                                                <div class="product-form__item">
                                                    <label class="header">Size: </label>
                                                    <div class="product-sizes"
                                                         data-sizes="{{ $product->colors->isEmpty() ? implode(',', $product->sizes->pluck('sizes')->flatten()->toArray()) : '' }}">
                                                        @foreach(['XS', 'S', 'M', 'L', 'XL'] as $size)
                                                            <div data-value="{{ $size }}" class="swatch-element {{ strtolower($size) }} available">
                                                                <input class="swatchInput"
                                                                       id="swatch-1-{{ strtolower($size) }}-{{ $product->id }}"
                                                                       type="radio"
                                                                       name="option-1-{{ $product->id }}"
                                                                       value="{{ $size }}">
                                                                <label class="swatchLbl medium rectangle"
                                                                       for="swatch-1-{{ strtolower($size) }}-{{ $product->id }}"
                                                                       title="{{ $size }}">
                                                                    {{ $size }}
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Sizes -->

                                            <!-- Product Actions -->
                                            <div class="product-action clearfix">
                                                <div class="product-form__item--quantity">
                                                    <div class="wrapQtyBtn">
                                                        <div class="qtyField">
                                                            <a class="qtyBtn minus" href="javascript:void(0);">
                                                                <i class="fa anm anm-minus-r" aria-hidden="true"></i>
                                                            </a>
                                                            <input type="text" id="Quantity_{{ $product->id }}" name="quantity" value="1" class="product-form__input qty">
                                                            <a class="qtyBtn plus" href="javascript:void(0);">
                                                                <i class="fa anm anm-plus-r" aria-hidden="true"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="product-form__item--submit">
                                                    <button type="submit" name="add" class="btn product-form__cart-submit">
                                                        <span>Add to Cart</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div> <!-- End Row -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.quick-view-popup').forEach(modal => {
        const colorRadios = modal.querySelectorAll('.swatch-element.color input');
        const sizeRadios = modal.querySelectorAll('.swatch-element input[name^="option-1"]');
        const selectedColorInput = modal.querySelector('input[id^="selected_color_id_"]');
        const selectedSizeInput = modal.querySelector('input[id^="selected_size_"]');
        const qtyInput = modal.querySelector('input[id^="Quantity_"]');
        const plusBtn = modal.querySelector('.qtyBtn.plus');
        const minusBtn = modal.querySelector('.qtyBtn.minus');

        function updateSizesForColor(colorInput = null) {
            const availableSizesRaw = colorInput
                ? (colorInput.closest('.swatch-element.color')?.dataset.sizes || '')
                : (modal.querySelector('.product-sizes')?.dataset.sizes || '');

            const availableSizes = availableSizesRaw.split(',')
                .map(s => s.trim().toUpperCase())
                .filter(s => s !== '');

            sizeRadios.forEach(sizeInput => {
                const sizeValue = sizeInput.value.trim().toUpperCase();
                const sizeDiv = sizeInput.closest('.swatch-element');
                const isAvailable = availableSizes.includes(sizeValue);
                sizeInput.disabled = !isAvailable;
                sizeDiv.classList.toggle('available', isAvailable);
                sizeDiv.classList.toggle('unavailable', !isAvailable);
                if (!isAvailable && sizeInput.checked) sizeInput.checked = false;
            });
        }

        const checkedColor = modal.querySelector('.swatch-element.color input:checked');
        const checkedSize = modal.querySelector('.swatch-element input[name^="option-1"]:checked');
        if (checkedColor) selectedColorInput.value = checkedColor.dataset.colorId;
        if (checkedSize) selectedSizeInput.value = checkedSize.value;
        updateSizesForColor(checkedColor);

        colorRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                selectedColorInput.value = this.dataset.colorId;
                updateSizesForColor(this);
            });
        });

        sizeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                selectedSizeInput.value = this.value;
            });
        });

        if (plusBtn && minusBtn && qtyInput) {
            plusBtn.addEventListener('click', () => qtyInput.value = +qtyInput.value + 1);
            minusBtn.addEventListener('click', () => {
                if (+qtyInput.value > 1) qtyInput.value = +qtyInput.value - 1;
            });
        }

        modal.querySelectorAll('.swatchLbl.color').forEach(label => {
            label.addEventListener('click', () => {
                const productId = label.dataset.productId;
                const newImg = label.dataset.img;
                const mainImage = document.getElementById('main-image-' + productId);
                if (mainImage && newImg) mainImage.src = newImg;
            });
        });
    });
});
</script>

<style>
.swatch-element.unavailable {
    opacity: 0.4;
    cursor: not-allowed;
}
.swatch-element.unavailable label {
    color: #999;
}
.swatch-element.color label.selected {
    border: 2px solid #000;  /* contour noir */
    box-shadow: 0 0 0 2px #000 inset;
    transform: scale(1.05);
}

</style>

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