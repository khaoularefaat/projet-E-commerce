@extends('layouts.myapp')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

 <!--Body Content-->
<div id="content">

    <!--Collection Banner-->
    <div class="collection-header">
        <div class="collection-hero">
            <div class="collection-hero__image">
                <img class="blur-up lazyload" 
                     data-src="assets/images/cat-women.jpg" 
                     src="assets/images/cat-women.jpg" 
                     alt="Women" 
                     title="Women" />
            </div>
            <div class="collection-hero__title-wrapper">
                <h1 class="collection-hero__title page-width">Category {{ $category->name }}</h1>
            </div>
        </div>
    </div>
    <!--End Collection Banner-->

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10">

                <!-- Category Description -->
                <div class="category-description" style="display:flex; flex-direction:column; align-items:center; text-align:center;">
                    <h3>Category Description</h3>
                    <p>{{ $category->description }}</p>
                </div>
                <hr>

                <!-- Toolbar -->
                <div class="toolbar mb-3">
                    <div class="filters-toolbar-wrapper">
                        <div class="row">
                            <div class="col-12 text-center">
                                <a href="{{ route('products.create', $category->id) }}" class="btn btn-primary">
                                    + Add Product
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product List -->
                <div class="productList product-load-more">

                    <div class="grid-products grid--view-items">
                        <div class="row">

                            @foreach($products as $product)
                            <div class="col-6 col-sm-6 col-md-4 col-lg-3 item">

                                <!-- Product Image -->
                                <div class="product-image">
                                    <a href="{{ route('products.show', $product->id) }}">
                                        <img class="primary blur-up lazyload"  
                                             src="{{ asset($product->images->first()->path) }}" 
                                             alt="{{ $product->name }}"  
                                             title="product">
                                        <img class="hover blur-up lazyload"  
                                             src="{{ asset($product->images->first()->path) }}" 
                                             alt="{{ $product->name }}" 
                                             title="product">
                                    </a>

                                    <!-- Product Actions -->
                                    <form class="variants add" action="{{ route('products.edit', $product->id) }}" method="get">
                                        <button class="btn btn-addto-cart" type="submit">Edit</button>
                                    </form>

                                    <div class="button-set">
                                        <!-- Quick View -->
                                        <a href="javascript:void(0)" 
                                           title="Quick View" 
                                           class="quick-view-popup quick-view" 
                                           data-toggle="modal" 
                                           data-target="#content_quickview_{{ $product->id }}">
                                           <i class="icon anm anm-search-plus-r"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('products.destroy', $product->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="compare add-to-compare">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <!-- End Product Actions -->
                                </div>
                                <!-- End Product Image -->

                                <!-- Product Details -->
                                <div class="product-details text-center">

                                    <!-- Product Name -->
                                    <div class="product-name">
                                        <a href="#">{{ $product->name }}</a>
                                    </div>

                                    <!-- Product Price -->
                                    <div class="product-price">
                                        <span class="price">${{ $product->price }}</span>
                                    </div>

                                    <!-- Variants (Colors) -->
                                    @if($product->colors->count() > 0)
                                    <ul class="swatches">
                                        @foreach($product->colors as $color)
                                        <li class="swatch medium rounded">
                                            <img src="{{ asset($color->images->first()->path) }}"   
                                                 alt="{{ $color->name }}" 
                                                 class="color-swatch"  
                                                 data-img="{{ asset($color->images->first()->path) }}">
                                        </li>
                                        @endforeach
                                    </ul>
                                    @endif

                                </div>
                                <!-- End Product Details -->

                            </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                <!-- Load More -->
                <div class="infinitpaginOuter">
                    <div class="infinitpagin">	
                        <a href="#" class="btn loadMore">Load More</a>
                    </div>
                </div>
                <!-- End Load More -->

            </div>
        </div>
    </div>
</div>
<!--End Body Content-->

<!--Scroll Top-->
<span id="site-scroll"><i class="icon anm anm-angle-up-r"></i></span>
<!--End Scroll Top-->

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

                                        <!-- Title -->
                                        <h2 class="product-single__title">{{ $product->name }}</h2>

                                        <!-- Stock Info -->
                                        <div class="prInfoRow">
                                            <div class="product-stock">
                                                <span class="instock">In Stock</span>
                                            </div>
                                        </div>

                                        <!-- Price -->
                                        <p class="product-single__price product-single__price-product-template">
                                            <span class="product-price__price product-price__sale product-price__sale--single">
                                                <span id="ProductPrice-product-template">
                                                    <span class="money">${{ $product->price }}</span>
                                                </span>
                                            </span>
                                        </p>

                                        <!-- Description -->
                                        <div class="product-single__description rte">
                                            {{ $product->description }}
                                        </div>

                                        <!-- Add to Cart Form -->
                                        <form method="POST"
                                              action=""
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

                                        </form>
                                        <!-- End Add to Cart Form -->

                                    </div>
                                </div>
                                <!-- End Product Details -->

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