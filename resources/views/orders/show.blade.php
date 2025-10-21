@extends('layouts.myapp')

@section('content')

<!--Body Content-->
<div id="page-content">

    <!--Page Title-->
    <div class="page section-header text-center">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">Order {{ $order->id }}</h1>
            </div>
        </div>
    </div>
    <!--End Page Title-->

    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-8 col-lg-8 main-col">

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
                            @foreach($orderItems as $orderitem)
                                <tr class="cart__row border-bottom line1 cart-flex border-top">
                                    <td class="cart__image-wrapper cart-flex-item">
                                        @if($orderitem->color_id === null)
                                            <a>
                                                <img class="cart__image" 
                                                     src="{{ asset($orderitem->product->images->first()->path) }}" 
                                                     alt="{{ $orderitem->product->name }}">
                                            </a>
                                        @else
                                            @php
                                                $colorImage = $orderitem->product->images
                                                            ->where('color_id', $orderitem->color_id)
                                                            ->first();
                                            @endphp
                                            <a>
                                                <img class="cart__image" 
                                                     src="{{ asset($colorImage ? $colorImage->path : $orderitem->product->images->first()->path) }}" 
                                                     alt="{{ $orderitem->product->name }}">
                                            </a>
                                        @endif
                                    </td>

                                    <td class="cart__meta small--text-left cart-flex-item">
                                        <div class="list-view-item__title">
                                            <a>{{ $orderitem->product->name }}</a>
                                        </div>
                                        <div class="cart__meta-text">
                                            @if($orderitem->color_id !== null)
                                                Color: {{ $orderitem->color->name }}
                                            @endif
                                            <br>Size: {{ $orderitem->size }} <br>
                                        </div>
                                    </td>

                                    <td class="cart__price-wrapper cart-flex-item">
                                        <span class="money">${{ $orderitem->product->price }}</span>
                                    </td>

                                    <td class="cart__update-wrapper cart-flex-item text-right">
                                        <div class="cart__qty text-center">
                                            <div class="qtyField">
                                                <input class="cart__qty-input qty" 
                                                       type="text" 
                                                       name="updates[]" 
                                                       id="qty" 
                                                       value="{{ $orderitem->quantity }}" 
                                                       pattern="[0-9]*">
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-right small--hide cart-price">
                                        <div><span class="money">${{ $orderitem->total }}</span></div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </form>   

            </div>

            <div class="col-12 col-sm-12 col-md-4 col-lg-4 cart__footer">
                <div class="solid-border p-3 shadow-sm rounded">
                    <h5 class="mb-4 text-center"><strong>Customer Information</strong></h5>

                    <ul class="list-unstyled mb-3">
                        <li class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Name:</span>
                            <span>{{ $order->user->customer->first_name }} {{ $order->user->customer->last_name }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Email:</span>
                            <span>{{ $order->user->customer->email ?? 'N/A' }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Phone:</span>
                            <span>{{ $order->user->customer->phone ?? 'N/A' }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Company:</span>
                            <span>{{ $order->user->customer->company ?? 'N/A' }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Address:</span>
                            <span>{{ $order->user->customer->address ?? 'N/A' }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Apartment:</span>
                            <span>{{ $order->user->customer->apartment ?? 'N/A' }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">City:</span>
                            <span>{{ $order->user->customer->city ?? 'N/A' }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Postcode:</span>
                            <span>{{ $order->user->customer->postcode ?? 'N/A' }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Country:</span>
                            <span>{{ $order->user->customer->country ?? 'N/A' }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">Zone:</span>
                            <span>{{ $order->user->customer->zone ?? 'N/A' }}</span>
                        </li>
                    </ul>

                </div>
            </div>

        </div>
    </div>

</div>
<!--End Body Content-->

@endsection
