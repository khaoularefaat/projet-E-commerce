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
</style>

<div id="page-content">
    <div id="MainContent" class="main-content" role="main">

        <!-- Breadcrumb -->
        <div class="page section-header text-center mb-0">
            <div class="page-title">
                <div class="wrapper">
                    <h1 class="page-width">Product Details</h1>
                </div>
            </div>
        </div>
        <!-- End Breadcrumb -->

        <!-- Product Section -->
        <div id="ProductSection-product-template" class="product-template__container prstyle1 container">
            <div class="product-single">
                <div class="row">

                    <!-- Product Images -->
                    <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="product-details-img">
                            <div class="product-thumb">
                                <div id="gallery" class="product-dec-slider-2 product-tab-left">
                                    @foreach($product->colors as $color)
                                        <a data-image="{{ asset($color->images->first()->path) }}"
                                           data-zoom-image="{{ asset($color->images->first()->path) }}"
                                           class="slick-slide slick-cloned" data-slick-index="-4" aria-hidden="true" tabindex="-1">
                                            <img class="blur-up lazyload" data-src="{{ asset($color->images->first()->path) }}"
                                                 src="{{ asset($color->images->first()->path) }}" alt="" />
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="zoompro-wrap product-zoom-right pl-20">
                                <div class="zoompro-span">
                                    <img class="blur-up lazyload zoompro"
                                         data-zoom-image="{{ asset($product->images->first()->path) }}"
                                         alt=""
                                         src="{{ asset($product->images->first()->path) }}" />
                                </div>
                                <div class="product-labels">
                                    <span class="lbl on-sale">Sale</span>
                                    <span class="lbl pr-label1">new</span>
                                </div>
                            </div>

                            <div class="lightboximages">
                                <a href="{{ asset($product->images->first()->path) }}" data-size="1462x2048"></a>
                            </div>
                        </div>
                    </div>
                    <!-- End Product Images -->

                    <!-- Product Info & Form -->
                    <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="product-single__meta">
                            <h1 class="product-single__title">{{ $product->name }}</h1>
                            <div class="product-nav clearfix">
                                <a href="#" class="next" title="Next">
                                    <i class="fa fa-angle-right" aria-hidden="true"></i>
                                </a>
                            </div>
                            <div class="prInfoRow">
                                <div class="product-stock">
                                    <span class="instock">In Stock</span>
                                    <span class="outstock hide">Unavailable</span>
                                </div>
                            </div>
                            <p class="product-single__price product-single__price-product-template">
                                <span class="visually-hidden">Regular price</span>
                                <span class="product-price__price product-price__sale product-price__sale--single">
                                    <span id="ProductPrice-product-template"><span class="money">${{$product->price}}</span></span>
                                </span>
                            </p>
                        </div>

                        <div class="product-single__description rte">
                            <ul>{{ $product->description }}</ul>
                        </div>

                        <!-- Product Form -->
                        <form method="POST" action="{{ route('carts.store') }}" id="product_form_10508262282"
                              accept-charset="UTF-8" class="product-form product-form-product-template hidedropdown"
                              enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <!-- Color Swatches -->
                            <div class="swatch clearfix swatch-0 option1" data-option-index="0">
                                <div class="product-form__item">
                                    <div class="product-colors">
                                        <input type="hidden" name="color_id" id="selected_color_id" value="">
                                        @foreach($product->colors as $index => $color)
                                            <div data-color="{{ $color->name }}"
                                                 data-sizes="{{ $color->sizes->isNotEmpty() ? implode(',', $color->sizes->pluck('sizes')->flatten()->toArray()) : 'none' }}"
                                                 class="swatch-element color {{ strtolower($color->name) }} available">
                                                <input class="swatchInput"
                                                       id="swatch-0-{{ strtolower($color->name) }}"
                                                       type="radio"
                                                       name="option-0"
                                                       value="{{ $color->name }}"
                                                       data-color-id="{{ $color->id }}"
                                                       {{ $index == 0 ? 'checked' : '' }}>
                                                <label class="swatchLbl color medium rectangle"
                                                       for="swatch-0-{{ strtolower($color->name) }}"
                                                       style="background-image:url({{ asset($color->images->first()->path) }});"
                                                       title="{{ $color->name }}">
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Size Swatches -->
                            <div class="swatch clearfix swatch-1 option2" data-option-index="1">
                                <div class="product-form__item">
                                    <label class="header">Size: </label>
                                    <div class="product-sizes"
                                         data-sizes="{{ $product->colors->isEmpty() ? implode(',', $product->sizes->pluck('sizes')->flatten()->toArray()) : '' }}">
                                        @foreach(['XS','S','M','L','XL'] as $size)
                                            <div data-value="{{ $size }}" class="swatch-element {{ strtolower($size) }} available">
                                                <input class="swatchInput" id="swatch-1-{{ strtolower($size) }}" type="radio" name="option-1" value="{{ $size }}">
                                                <label class="swatchLbl medium rectangle" for="swatch-1-{{ strtolower($size) }}" title="{{ $size }}">{{ $size }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="size" id="selected_size" value="">

                            <p class="infolinks">
                                <a href="#sizechart" class="sizelink btn"> Size Guide</a>
                                <a href="#productInquiry" class="emaillink btn"> Ask About this Product</a>
                                <a href="#productReviews" class="emaillink btn"> Product Reviews</a>
                                <a href="#productReviews1" class="sizelink btn"> Shipping & Returns</a>
                            </p>

                            <!-- Product Action -->
                            <div class="product-action clearfix">
                                <div class="product-form__item--quantity">
                                    <div class="wrapQtyBtn">
                                        <div class="qtyField">
                                            <a class="qtyBtn minus" href="javascript:void(0);"><i class="fa anm anm-minus-r" aria-hidden="true"></i></a>
                                            <input type="text" id="Quantity" name="quantity" value="1" class="product-form__input qty">
                                            <a class="qtyBtn plus" href="javascript:void(0);"><i class="fa anm anm-plus-r" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-form__item--submit">
                                    <button type="submit" name="add" class="btn product-form__cart-submit"><span>Add to cart</span></button>
                                </div>
                                <div class="shopify-payment-button" data-shopify="payment-button">
                                    <a href="{{ route('checkouts.index') }}" class="shopify-payment-button__button shopify-payment-button__button--unbranded">
                                        Buy it now
                                    </a>
                                </div>
                            </div>
                            <!-- End Product Action -->
                        </form>
                        <!-- End Product Form -->
                    </div>
                    <!-- End Product Info & Form -->

                </div>
            </div>
            <!-- End Product Single -->

            <!-- Product Features -->
            <div class="prFeatures">
                <div class="row">
                    <div class="col-12 col-sm-6 col-md-6 col-lg-3 feature">
                        <img src="assets/images/credit-card.png" alt="Safe Payment" title="Safe Payment" />
                        <div class="details"><h3>Safe Payment</h3>Pay with the world's most payment methods.</div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-3 feature">
                        <img src="assets/images/shield.png" alt="Confidence" title="Confidence" />
                        <div class="details"><h3>Confidence</h3>Protection covers your purchase and personal data.</div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-3 feature">
                        <img src="assets/images/worldwide.png" alt="Worldwide Delivery" title="Worldwide Delivery" />
                        <div class="details"><h3>Worldwide Delivery</h3>FREE & fast shipping to over 200+ countries & regions.</div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-3 feature">
                        <img src="assets/images/phone-call.png" alt="Hotline" title="Hotline" />
                        <div class="details"><h3>Hotline</h3>Talk to help line for your question on 4141 456 789, 4125 666 888</div>
                    </div>
                </div>
            </div>
            <!-- End Product Features -->

            <!-- Related Products -->
            <div class="related-product grid-products">
                <header class="section-header">
                    <h2 class="section-header__title text-center h2"><span>Related Products</span></h2>
                </header>
                <div class="productPageSlider">
                    @foreach($products as $product)
                        <div class="col-12 item">
                            <div class="product-image">
                                <a href="{{ route('products.show',$product->id) }}">
                                    <img class="primary blur-up lazyload" src="{{ asset($product->images->first()->path) }}" alt="image" title="product">
                                    <img class="hover blur-up lazyload" src="{{ asset($product->images->first()->path) }}" alt="image" title="product">
                                </a>
                                <form class="variants add" action="#" onclick="window.location.href='{{ route('products.show',$product->id) }}'" method="post">
                                    <button class="btn btn-addto-cart" type="button" tabindex="0">Select Options</button>
                                </form>
                            </div>
                            <div class="product-details text-center">
                                <div class="product-name">
                                    <a href="#">{{ $product->name }}</a>
                                </div>
                                <div class="product-price">
                                    <span class="price">${{ $product->price }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <!-- End Related Products -->

        </div>
        <!-- End Product Section -->

    </div>
</div>

         <div class="hide">
    <div id="sizechart">

        <!-- Women's Size Chart -->
        <h3>WOMEN'S BODY SIZING CHART</h3>
        <table>
            <tbody>
                <tr>
                    <th>Size</th>
                    <th>XS</th>
                    <th>S</th>
                    <th>M</th>
                    <th>L</th>
                    <th>XL</th>
                </tr>
                <tr>
                    <td>Chest</td>
                    <td>31" - 33"</td>
                    <td>33" - 35"</td>
                    <td>35" - 37"</td>
                    <td>37" - 39"</td>
                    <td>39" - 42"</td>
                </tr>
                <tr>
                    <td>Waist</td>
                    <td>24" - 26"</td>
                    <td>26" - 28"</td>
                    <td>28" - 30"</td>
                    <td>30" - 32"</td>
                    <td>32" - 35"</td>
                </tr>
                <tr>
                    <td>Hip</td>
                    <td>34" - 36"</td>
                    <td>36" - 38"</td>
                    <td>38" - 40"</td>
                    <td>40" - 42"</td>
                    <td>42" - 44"</td>
                </tr>
                <tr>
                    <td>Regular inseam</td>
                    <td>30"</td>
                    <td>30½"</td>
                    <td>31"</td>
                    <td>31½"</td>
                    <td>32"</td>
                </tr>
                <tr>
                    <td>Long (Tall) Inseam</td>
                    <td>31½"</td>
                    <td>32"</td>
                    <td>32½"</td>
                    <td>33"</td>
                    <td>33½"</td>
                </tr>
            </tbody>
        </table>

        <!-- Men's Size Chart -->
        <h3>MEN'S BODY SIZING CHART</h3>
        <table>
            <tbody>
                <tr>
                    <th>Size</th>
                    <th>XS</th>
                    <th>S</th>
                    <th>M</th>
                    <th>L</th>
                    <th>XL</th>
                    <th>XXL</th>
                </tr>
                <tr>
                    <td>Chest</td>
                    <td>33" - 36"</td>
                    <td>36" - 39"</td>
                    <td>39" - 41"</td>
                    <td>41" - 43"</td>
                    <td>43" - 46"</td>
                    <td>46" - 49"</td>
                </tr>
                <tr>
                    <td>Waist</td>
                    <td>27" - 30"</td>
                    <td>30" - 33"</td>
                    <td>33" - 35"</td>
                    <td>36" - 38"</td>
                    <td>38" - 42"</td>
                    <td>42" - 45"</td>
                </tr>
                <tr>
                    <td>Hip</td>
                    <td>33" - 36"</td>
                    <td>36" - 39"</td>
                    <td>39" - 41"</td>
                    <td>41" - 43"</td>
                    <td>43" - 46"</td>
                    <td>46" - 49"</td>
                </tr>
            </tbody>
        </table>

        <!-- Size Image -->
        <div style="padding-left: 30px;">
            <img src="assets/images/size.jpg" alt="">
        </div>

    </div>
</div>




<div class="hide">
    <div id="productReviews1">
        <div id="sizechart">

            <!-- Shipping & Returns Section -->
            <h3>Shipping &amp; Returns</h3>

            <!-- Returns Policy -->
            <h4>Returns Policy</h4>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce eros justo, 
                accumsan non dui sit amet. Phasellus semper volutpat mi sed imperdiet. 
                Ut odio lectus, vulputate non ex non, mattis sollicitudin purus. 
                Mauris consequat justo a enim interdum, in consequat dolor accumsan. 
                Nulla iaculis diam purus, ut vehicula leo efficitur at.
            </p>
            <p>
                Interdum et malesuada fames ac ante ipsum primis in faucibus. 
                In blandit nunc enim, sit amet pharetra erat aliquet ac.
            </p>

            <!-- Shipping -->
            <h4>Shipping</h4>
            <p>
                Pellentesque ultrices ut sem sit amet lacinia. Sed nisi dui, ultrices ut turpis pulvinar. 
                Sed fringilla ex eget lorem consectetur, consectetur blandit lacus varius. 
                Duis vel scelerisque elit, et vestibulum metus. Integer sit amet tincidunt tortor. 
                Ut lacinia ullamcorper massa, a fermentum arcu vehicula ut. Ut efficitur faucibus dui. 
                Nullam tristique dolor eget turpis consequat varius. Quisque a interdum augue. 
                Nam ut nibh mauris.
            </p>

        </div>
    </div>
</div>

<script src="{{ asset('assets/js/vendor/photoswipe.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/photoswipe-ui-default.min.js') }}"></script>
<script>
const colorRadios = document.querySelectorAll('.swatch-element.color input');
const sizeElements = document.querySelectorAll('.swatch-element input[name="option-1"]');

function updateSizesForColor(colorInput) {
    const parent = colorInput.closest('.swatch-element.color');
    const availableSizes = parent.dataset.sizes.split(',');

    sizeElements.forEach(sizeInput => {
        const sizeDiv = sizeInput.closest('.swatch-element');
        if (availableSizes.includes(sizeInput.value)) {
            sizeInput.disabled = false;
            sizeDiv.classList.add('available');
            sizeDiv.classList.remove('unavailable');
        } else {
            sizeInput.disabled = true;
            sizeDiv.classList.add('unavailable');
            sizeDiv.classList.remove('available');
            sizeInput.checked = false;
        }
    });
}


document.addEventListener('DOMContentLoaded', () => {
    const selectedColor = document.querySelector('.swatch-element.color input:checked');
    if (selectedColor) {
        updateSizesForColor(selectedColor);
    }
});


colorRadios.forEach(color => {
    color.addEventListener('change', function() {
        updateSizesForColor(this);
    });
});
const plusBtn = document.querySelector('.qtyBtn.plus');
const minusBtn = document.querySelector('.qtyBtn.minus');
const qtyInput = document.getElementById('Quantity');

plusBtn.addEventListener('click', () => {
    qtyInput.value = parseInt(qtyInput.value) + 1;
});

minusBtn.addEventListener('click', () => {
    if (parseInt(qtyInput.value) > 1) {
        qtyInput.value = parseInt(qtyInput.value) - 1;
    }
});
const colorRadiosInput = document.querySelectorAll('.swatch-element.color input');
const selectedColorInput = document.getElementById('selected_color_id');

colorRadiosInput.forEach(radio => {
    radio.addEventListener('change', function() {
        selectedColorInput.value = this.dataset.colorId;
    });
});


document.addEventListener('DOMContentLoaded', () => {
    const checkedColor = document.querySelector('.swatch-element.color input:checked');
    if (checkedColor) {
        selectedColorInput.value = checkedColor.dataset.colorId;
    }
});

function updateSizesForColor(colorInput = null) {
    let availableSizes = [];

    if (colorInput) {
 
        const parent = colorInput.closest('.swatch-element.color');
        availableSizes = parent.dataset.sizes ? parent.dataset.sizes.split(',') : [];
    } else {

        const sizesContainer = document.querySelector('.product-sizes');
        availableSizes = sizesContainer.dataset.sizes ? sizesContainer.dataset.sizes.split(',') : [];
    }

    sizeElements.forEach(sizeInput => {
        const sizeDiv = sizeInput.closest('.swatch-element');
        if (availableSizes.includes(sizeInput.value)) {
            sizeInput.disabled = false;
            sizeDiv.classList.add('available');
            sizeDiv.classList.remove('unavailable');
        } else {
            sizeInput.disabled = true;
            sizeDiv.classList.add('unavailable');
            sizeDiv.classList.remove('available');
            sizeInput.checked = false;
        }
    });
}


document.addEventListener('DOMContentLoaded', () => {
    const selectedColor = document.querySelector('.swatch-element.color input:checked');
    if (selectedColor) {
        updateSizesForColor(selectedColor);
    } else {

        updateSizesForColor();
    }
});


colorRadios.forEach(color => {
    color.addEventListener('change', function() {
        updateSizesForColor(this);
    });
});
const sizeRadios = document.querySelectorAll('.swatch-element input[name="option-1"]');
const selectedSizeInput = document.getElementById('selected_size');

sizeRadios.forEach(radio => {
    radio.addEventListener('change', function() {
        selectedSizeInput.value = this.value;
    });
});


document.addEventListener('DOMContentLoaded', () => {
    const checkedSize = document.querySelector('.swatch-element input[name="option-1"]:checked');
    if (checkedSize) {
        selectedSizeInput.value = checkedSize.value;
    }
});


$(function(){
        var $pswp = $('.pswp')[0],
                image = [],
                getItems = function() {
                    var items = [];
                    $('.lightboximages a').each(function() {
                        var $href   = $(this).attr('href'),
                            $size   = $(this).data('size').split('x'),
                            item = {
                                src : $href,
                                w: $size[0],
                                h: $size[1]
                            }
                            items.push(item);
                    });
                    return items;
                }
            var items = getItems();
        
            $.each(items, function(index, value) {
                image[index]     = new Image();
                image[index].src = value['src'];
            });
            $('.prlightbox').on('click', function (event) {
                event.preventDefault();
              
                var $index = $(".active-thumb").parent().attr('data-slick-index');
                $index++;
                $index = $index-1;
        
                var options = {
                    index: $index,
                    bgOpacity: 0.9,
                    showHideOpacity: true
                }
                var lightBox = new PhotoSwipe($pswp, PhotoSwipeUI_Default, items, options);
                lightBox.init();
            });
        });
</script>
        
@endsection