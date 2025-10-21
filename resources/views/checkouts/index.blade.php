@extends('layouts.myapp')

@section('content')
<!--Body Content-->
    <div id="page-content">
    	<!--Page Title-->
    	<div class="page section-header text-center">
			<div class="page-title">
        		<div class="wrapper"><h1 class="page-width">Checkout</h1></div>
      		</div>
		</div>
        <!--End Page Title-->
        
        <div class="container">
        	<div class="row">
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3">
                    <div class="customer-box returning-customer">
                        <h3><i class="icon anm anm-user-al"></i> Billing details</h3>
                        
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3">
                    <div class="customer-box customer-coupon">
                        <h3 class="font-15 xs-font-13"><i class="icon anm anm-gift-l"></i> Your Order </h3>
                       
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('checkouts.store') }}" enctype="multipart/form-data">
                @csrf
            <div class="row billing-fields">
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 sm-margin-30px-bottom">
                    <div class="create-ac-content bg-light-gray padding-20px-all">
                        
                            <fieldset>
                                
                                <div class="row">
                                    <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                        <label for="input-firstname">First Name <span class="required-f">*</span></label>
                                        <input name="first_name" value="{{ $customer->first_name ?? '' }}" id="input-firstname" type="text" required>
                                    </div>
                                    <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                        <label for="input-lastname">Last Name <span class="required-f">*</span></label>
                                        <input name="last_name" value="{{ $customer->last_name ?? '' }}" id="input-lastname" type="text" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                        <label for="input-email">E-Mail <span class="required-f">*</span></label>
                                        <input name="email" value="{{ $user->email }} " id="input-email" type="email" readonly>
                                    </div>
                                    <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                        <label for="input-telephone">Telephone <span class="required-f">*</span></label>
                                        <input name="phone" value="{{ $customer->phone ?? '' }}" id="input-telephone" type="tel" required>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <div class="row">
                                    <div class="form-group col-md-6 col-lg-6 col-xl-6">
                                        <label for="input-company">Company</label>
                                        <input name="company" value="{{ $customer->company ?? '' }}" id="input-company" type="text" required>
                                    </div>
                                    <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                        <label for="input-address-1">Address <span class="required-f">*</span></label>
                                        <input name="address" value="{{ $customer->address ?? '' }}" id="input-address-1" type="text" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6 col-lg-6 col-xl-6">
                                        <label for="input-address-2">Apartment <span class="required-f">*</span></label>
                                        <input name="apartment" value="{{ $customer->apartment ?? '' }}" id="input-address-2" type="text" required>
                                    </div>
                                    <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                        <label for="input-city">City <span class="required-f">*</span></label>
                                        <input name="city" value="{{ $customer->city ?? '' }}" id="input-city" type="text" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                        <label for="input-postcode">Post Code <span class="required-f">*</span></label>
                                        <input name="postcode" value="{{ $customer->postcode ?? '' }}" id="input-postcode" type="text" required>
                                    </div>
                                    <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                        <label for="input-country">Country <span class="required-f">*</span></label>
                                        <select name="country" id="input-country" required>
                                            <option value="" disabled selected> --- Please Select --- </option>
                                            
                                                <option value="Algeria">Algeria</option>
                                                <option value="Angola">Angola</option>
                                                <option value="Benin">Benin</option>
                                                <option value="Botswana">Botswana</option>
                                                <option value="Cameroon">Cameroon</option>
                                                <option value="DR Congo">DR Congo</option>
                                                <option value="Egypt">Egypt</option>
                                                <option value="Ethiopia">Ethiopia</option>
                                                <option value="Gabon">Gabon</option>
                                                <option value="Gambia">Gambia</option>
                                                <option value="Ghana">Ghana</option>
                                                <option value="Kenya">Kenya</option>
                                                <option value="Lesotho">Lesotho</option>
                                                <option value="Libya">Libya</option>
                                                <option value="Madagascar">Madagascar</option>
                                                <option value="Malawi">Malawi</option>
                                                <option value="Mali">Mali</option>
                                                <option value="Mauritius">Mauritius</option>
                                                <option value="Morocco">Morocco</option>
                                                <option value="Mozambique">Mozambique</option>
                                                <option value="Namibia">Namibia</option>
                                                <option value="Niger">Niger</option>
                                                <option value="Rwanda">Rwanda</option>
                                                <option value="Senegal">Senegal</option>
                                                <option value="Seychelles">Seychelles</option>
                                                <option value="South Africa">South Africa</option>
                                                <option value="Swaziland">Swaziland</option>
                                                <option value="Tanzania">Tanzania</option>
                                                <option value="Tunisia">Tunisia</option>
                                                <option value="Uganda">Uganda</option>
                                                <option value="Zambia">Zambia</option>
                                                <option value="Zimbabwe">Zimbabwe</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6 col-lg-6 col-xl-6">
                                        <label for="input-address-2">Region / State  <span class="required-f">*</span></label>
                                        <input name="zone" value="{{ $customer->zone ?? '' }}" id="input-address-2" type="text" required>
                                    </div>
                                    
                                </div>
                            </fieldset>

                            

                            <fieldset>
                                <div class="row">
                                    <div class="form-group col-md-12 col-lg-12 col-xl-12">
                                        <label for="input-company">Order Notes <span class="required-f">*</span></label>
                                        <textarea class="form-control resize-both" rows="3"  name="note" required></textarea>
                                    </div>
                                </div>
                            </fieldset>
                        
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                    <div class="your-order-payment">
                        <div class="your-order">
                            

                            <div class="table-responsive-sm order-table"> 
                                <table class="bg-white table table-bordered table-hover text-center">
                                    <thead>
                                        <tr>
                                            <th class="text-left">Product Name</th>
                                            <th>Price</th>
                                            <th>Size</th>
                                            <th>Qty</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($carts as $cart)
                                        <tr>
                                            <td class="text-left">{{ $cart->product->name }}</td>
                                            <td>${{ $cart->product->price }}</td>
                                            <td>{{ $cart->size }}</td>
                                            <td>{{ $cart->quantity }}</td>
                                            <td>${{ $cart->quantity * $cart->product->price }}</td>
                                        </tr>
                                        @endforeach
                                       
                                        
                                    </tbody>
                                    <tfoot class="font-weight-600">
                                        <tr>
                                            <td colspan="4" class="text-right">Shipping </td>
                                            <td>$50.00</td>
                                        </tr>
                                        <tr>
                                             @php
                        $grandTotal = 50;
                      @endphp

                       @foreach($carts as $cart)
                        @php
                       $grandTotal += $cart->quantity * $cart->product->price;

                       @endphp
                    @endforeach
                                            <td colspan="4" class="text-right">Total</td>
                                            <td>${{ $grandTotal }}</td>
                                            <input type="hidden" name="total" value="{{ $grandTotal }}">
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        
                        <hr />

                        <div class="your-payment">
                            <h2 class="payment-title mb-3">payment method</h2>
                            <div class="payment-method">
                                <div class="payment-accordion">
                                    <div id="accordion" class="payment-section">
                                        
                                        
                                        
                                        <div class="card mb-2">
                                            <div class="card-header">
                                                <a class="collapsed card-link" data-toggle="collapse" href="#collapseFour"> Payment Information </a>
                                            </div>
                                            <div id="collapseFour" class="collapse" data-parent="#accordion">
                                                <div class="card-body">
                                                    <fieldset>
                                                        <div class="row">
                                                            <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                                                <label for="input-cardname">Name on Card <span class="required-f">*</span></label>
                                                                <input name="name_on_card" value="" placeholder="Card Name" id="input-cardname" class="form-control" type="text" required>
                                                            </div>
                                                            <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                                                <label for="input-country">Credit Card Type <span class="required-f">*</span></label>
                                                                <select name="card_type" class="form-control" required>
                                                                    <option value="" selected disabled> --- Please Select --- </option>
                                                                    <option value="American Express">American Express</option>
                                                                    <option value="Visa Card">Visa Card</option>
                                                                    <option value="Master Card">Master Card</option>
                                                                    <option value="Discover Card">Discover Card</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                                                <label for="input-cardno">Credit Card Number  <span class="required-f">*</span></label>
                                                                <input name="card_number" value="" placeholder="Credit Card Number" id="input-cardno" class="form-control" type="text" required>
                                                            </div>
                                                            <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                                                <label for="input-cvv">CVV Code <span class="required-f">*</span></label>
                                                                <input name="cvv" value="" placeholder="Card Verification Number" id="input-cvv" class="form-control" type="text" required>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                                                <label>Expiration Date <span class="required-f">*</span></label>
                                                                <input type="date" name="expiration_date" class="form-control" required>
                                                            </div>
                                                            <div class="form-group col-md-6 col-lg-6 col-xl-6 required">
                                                                <img class="padding-25px-top xs-padding-5px-top" src="assets/images/payment-img.jpg" alt="card" title="card" />
                                                            </div>
                                                        </div>
                                                    </fieldset>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="order-button-payment">
                                    <button class="btn" value="Place order" type="submit">Place order</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>



        </div>
        
    </div>
    <!--End Body Content-->
@endsection