<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductImage;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
{
    $user = Auth::user();
    $carts = Cart::with('product.images')
        ->where('user_id', $user->id)
        ->get();

    return view('carts.index', compact('carts'));
}

public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'color_id'   => 'nullable|exists:product_colors,id',
        'quantity'   => 'required|integer|min:1',
        'size'       => 'nullable|string',
    ]);

    Cart::create([
        'user_id'    => Auth::id(),
        'product_id' => $request->product_id,
        'color_id'   => $request->color_id,
        'quantity'   => $request->quantity,
        'size'       => $request->size,
    ]);

    return to_route('carts.index')->with('success', 'Product added to cart successfully!');
}

public function remove($id)
{
    $cartItem = Cart::where('id', $id)
        ->where('user_id', Auth::id())
        ->first();

    $cartItem->delete();

    return redirect()->back()->with('success', 'Product removed from cart successfully!');
}

}
