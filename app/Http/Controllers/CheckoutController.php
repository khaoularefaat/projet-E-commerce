<?php

namespace App\Http\Controllers;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function index()
{
    $user = Auth::user();
    $carts = Cart::with('product.images')
        ->where('user_id', $user->id)
        ->get();
    
    $customer = Customer::where('user_id', Auth::id())->first();

    if ($customer) {
        return view('checkouts.index', compact('carts', 'user', 'customer'));
    } else {
        return view('checkouts.index', compact('carts', 'user'));
    }
}

public function store(Request $request)
{
    $request->validate([
        'first_name'      => 'required|string|max:255',
        'last_name'       => 'required|string|max:255',
        'email'           => 'required|email',
        'phone'           => 'required|string|max:20',
        'company'         => 'nullable|string|max:255',
        'address'         => 'required|string|max:255',
        'apartment'       => 'nullable|string|max:255',
        'city'            => 'required|string|max:255',
        'postcode'        => 'required|string|max:20',
        'country'         => 'required|string|max:255',
        'zone'            => 'required|string|max:255',
        'name_on_card'    => 'required|string|max:255',
        'card_type'       => 'required|string|max:255',
        'card_number'     => 'required|string|max:20',
        'cvv'             => 'required|string|max:5',
        'expiration_date' => 'required|string|max:10',
        'total'           => 'required|numeric',
    ]);

    $customer = Customer::where('user_id', Auth::id())->first();

    if ($customer) {
        $customer->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'company'    => $request->company,
            'address'    => $request->address,
            'apartment'  => $request->apartment,
            'city'       => $request->city,
            'postcode'   => $request->postcode,
            'country'    => $request->country,
            'zone'       => $request->zone,
        ]);
    } else {
        Customer::create([
            'user_id'    => Auth::id(),
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'company'    => $request->company,
            'address'    => $request->address,
            'apartment'  => $request->apartment,
            'city'       => $request->city,
            'postcode'   => $request->postcode,
            'country'    => $request->country,
            'zone'       => $request->zone,
        ]);
    }

    $order = Order::create([
        'user_id'        => Auth::id(),
        'name_on_card'   => $request->name_on_card,
        'card_type'      => $request->card_type,
        'card_number'    => $request->card_number,
        'cvv'            => $request->cvv,
        'expiration_date'=> $request->expiration_date,
        'note'           => $request->note,
        'total'          => $request->total,
    ]);

    $carts = Cart::where('user_id', Auth::id())->get();

    foreach ($carts as $cart) {
        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $cart->product_id,
            'color_id'   => $cart->color_id,
            'quantity'   => $cart->quantity,
            'size'       => $cart->size,
            'total'      => $cart->quantity * $cart->product->price,
        ]);
    }

    return back()->with('success', 'Checkout completed successfully!');
}


}
