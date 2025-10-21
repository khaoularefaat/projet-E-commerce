@extends('layouts.myapp')

@section('content')

<!--Body Content-->
<div id="page-content">

    <!-- Page Title -->
    <div class="page section-header text-center">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">Your cart</h1>
            </div>
        </div>
    </div>
    <!-- End Page Title -->

    <div class="container">
        <div class="row">

            <!-- Cart Items -->
            <div class="col-12 col-md-8 main-col">
                <form action="#" method="post" class="cart style2">
                    <table>
                        <thead class="cart__row cart__header">
                            <tr>
                                <th colspan="2" class="text-center">Product</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-right">Total</th>
                                <th class="action">&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($carts as $cart)
                            <tr class="cart__row border-bottom line1 cart-flex border-top">

                                <!-- Product Image -->
                                <td class="cart__image-wrapper cart-flex-item">
                                    @if($cart->color_id === null)
                                        <a href="{{ route('products.show',$cart->product_id) }}">
                                            <img class="cart__image" src="{{ asset($cart->product->images->first()->path) }}" alt="{{ $cart->product->name }}">
                                        </a>
                                    @else
                                        @php
                                            $colorImage = $cart->product->images->where('color_id', $cart->color_id)->first();
                                        @endphp
                                        <a href="{{ route('products.show',$cart->product_id) }}">
                                            <img class="cart__image" src="{{ asset($colorImage ? $colorImage->path : $cart->product->images->first()->path) }}" alt="{{ $cart->product->name }}">
                                        </a>
                                    @endif
                                </td>

                                <!-- Product Details -->
                                <td class="cart__meta small--text-left cart-flex-item">
                                    <div class="list-view-item__title">
                                        <a href="#">{{ $cart->product->name }}</a>
                                    </div>
                                    <div class="cart__meta-text">
                                        @if($cart->color_id !== null)
                                            Color: {{ $cart->color->name }}
                                        @endif
                                        <br>Size: {{ $cart->size }} <br>
                                    </div>
                                </td>

                                <!-- Price -->
                                <td class="cart__price-wrapper cart-flex-item">
                                    <span class="money">${{ $cart->product->price }}</span>
                                </td>

                                <!-- Quantity -->
                                <td class="cart__update-wrapper cart-flex-item text-right">
                                    <div class="cart__qty text-center">
                                        <div class="qtyField">
                                            <input class="cart__qty-input qty" type="text" name="updates[]" value="{{ $cart->quantity }}" pattern="[0-9]*">
                                        </div>
                                    </div>
                                </td>

                                <!-- Total -->
                                <td class="text-right small--hide cart-price">
                                    <div><span class="money">${{ $cart->quantity * $cart->product->price }}</span></div>
                                </td>

                                <!-- Remove Item -->
                                <td class="text-center small--hide">
                                    <a href="{{ route('cart.remove', $cart->id) }}" 
                                       class="btn btn--secondary cart__remove" 
                                       title="Remove item"
                                       onclick="return confirm('Are you sure you want to remove this item?');">
                                        <i class="icon anm anm-times-l"></i>
                                    </a>
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-left">
                                    <a href="{{ route('products.index') }}" class="btn--link cart-continue">
                                        <i class="icon icon-arrow-circle-left"></i> Continue shopping
                                    </a>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </form>
            </div>

            <!-- Cart Summary -->
            <div class="col-12 col-md-4 cart__footer">
                <div class="solid-border p-3">

                    <!-- Subtotal -->
                    <div class="row mb-3">
                        <span class="col-6 cart__subtotal-title"><strong>Subtotal</strong></span>
                        @php
                            $grandTotal = 0;
                        @endphp
                        @foreach($carts as $cart)
                            @php
                                $grandTotal += $cart->quantity * $cart->product->price;
                            @endphp
                        @endforeach
                        <span class="col-6 cart__subtotal text-right"><span class="money">${{ $grandTotal }}</span></span>
                    </div>

                    <div class="cart__shipping mb-3">
                        Shipping &amp; taxes calculated at checkout
                    </div>

                    <!-- Checkout Button -->
                    <form action="{{ route('checkouts.index') }}" method="GET">
                        <input type="submit" name="checkout" class="btn btn--small-wide checkout" value="Checkout">
                    </form>

                    <!-- Payment Image -->
                    <div class="paymnet-img mt-3">
                        <img src="assets/images/payment-img.jpg" alt="Payment">
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
<!--End Body Content-->

@endsection
