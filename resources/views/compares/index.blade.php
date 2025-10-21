@extends('layouts.myapp')

@section('content')

<div id="page-content">
    <!-- Page Title -->
    <div class="page section-header text-center">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">Compare Product</h1>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="row">
            <div class="col-12 main-col">
                <div class="compare-page compare-page2">
                    <div class="table-wrapper table-responsive">
                        <table class="table">
                            <thead>
                                <tr class="th-compare">
                                    @foreach($compares as $compare)
                                        <td class="item-row" valign="middle">
                                            <!-- Remove Button -->
                                            <button type="button" 
                                                onclick="if(confirm('Are you sure you want to delete?')) { window.location.href='{{ route('compare.remove', $compare->id) }}'; }" 
                                                class="remove-compare">
                                                <i class="anm anm-times-l" aria-hidden="true"></i>
                                            </button>

                                            <!-- Product Name -->
                                            <div class="grid-link__title">{{ $compare->product->name }}</div>

                                            <!-- Product Image -->
                                            <div class="item-row">
                                                @php
                                                    $colorImage = $compare->color_id 
                                                        ? $compare->product->images->where('color_id', $compare->color_id)->first() 
                                                        : null;
                                                @endphp
                                                <img src="{{ asset($colorImage ? $colorImage->path : $compare->product->images->first()->path) }}" 
                                                     alt="{{ $compare->product->name }}" 
                                                     class="featured-image"/>
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody id="table-compare">
                                <tr>
                                    @foreach($compares as $compare)
                                        <td class="item-row" valign="middle">
                                            <div class="product-price product_price"><span>${{ $compare->product->price }}</span></div>
                                        </td>
                                    @endforeach
                                </tr>

                                <tr>
                                    @foreach($compares as $compare)
                                        <td class="item-row" valign="middle">
                                            <p class="description-compare">{{ $compare->product->description }}</p>
                                        </td>
                                    @endforeach
                                </tr>

                                <tr>
                                    @foreach($compares as $compare)
                                        <td class="item-row" valign="middle">
                                            <p>In stock</p>
                                        </td>
                                    @endforeach
                                </tr>

                                <tr>
                                    @foreach($compares as $compare)
                                        <td class="item-row" valign="middle" align="center">
                                            <a href="{{ route('products.show', $compare->product_id) }}" class="add-to-cart btn btn-solid" title="Add to Cart">
                                                Add to Cart
                                            </a>
                                        </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>                  
                </div>                  
            </div>
        </div>
    </div>
</div>

@endsection
