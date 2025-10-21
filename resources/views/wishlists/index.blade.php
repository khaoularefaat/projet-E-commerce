@extends('layouts.myapp')

@section('content')

<!--Body Content-->
<div id="page-content">

    <!-- Page Title -->
    <div class="page section-header text-center">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">Wish List</h1>
            </div>
        </div>
    </div>
    <!-- End Page Title -->

    <div class="container">
        <div class="row">
            <div class="col-12 main-col">

                <form action="#">
                    <div class="wishlist-table table-content table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="product-name text-center alt-font">Remove</th>
                                    <th class="product-price text-center alt-font">Images</th>
                                    <th class="product-name alt-font">Product</th>
                                    <th class="product-price text-center alt-font">Unit Price</th>
                                    <th class="stock-status text-center alt-font">Stock Status</th>
                                    <th class="product-subtotal text-center alt-font">Add to Cart</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($wishlists as $wishlist)
                                <tr>
                                    <!-- Remove button -->
                                    <td class="product-remove text-center" valign="middle">
                                        <a href="{{ route('wishlist.remove', $wishlist->id) }}" 
                                           onclick="return confirm('Are you sure you want to delete this wish?');">
                                            <i class="icon anm anm-times-l"></i>
                                        </a>
                                    </td>

                                    <!-- Product Image -->
                                    <td class="product-thumbnail text-center">
                                        @if($wishlist->color_id === null)
                                            <img src="{{ asset($wishlist->product->images->first()->path) }}" 
                                                 alt="{{ $wishlist->product->name }}" title="" />
                                        @else
                                            @php
                                                $colorImage = $wishlist->product->images->where('color_id', $wishlist->color_id)->first();
                                            @endphp
                                            <img src="{{ asset($colorImage ? $colorImage->path : $wishlist->product->images->first()->path) }}" 
                                                 alt="{{ $wishlist->product->name }}" title="" />
                                        @endif
                                    </td>

                                    <!-- Product Name -->
                                    <td class="product-name">
                                        <h4 class="no-margin">
                                            <a href="{{ route('products.show', $wishlist->product_id) }}">
                                                {{ $wishlist->product->name }}
                                            </a>
                                        </h4>
                                    </td>

                                    <!-- Unit Price -->
                                    <td class="product-price text-center">
                                        <span class="amount">${{ $wishlist->product->price }}</span>
                                    </td>

                                    <!-- Stock Status -->
                                    <td class="stock text-center">
                                        <span class="in-stock">in stock</span>
                                    </td>

                                    <!-- Add to Cart -->
                                    <td class="product-subtotal text-center">
                                        <a href="{{ route('products.show', $wishlist->product_id) }}" class="btn btn-small">
                                            Add To Cart
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>                   

            </div>
        </div>
    </div>

</div>
<!-- End Body Content -->

@endsection
