<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;
use App\Models\ProductSize;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
{
    $user = Auth::user();
    $wishlists = Wishlist::with('product.images')
        ->where('user_id', $user->id)
        ->get();

    return view('wishlists.index', compact('wishlists'));
}

public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'color_id'   => 'nullable|exists:product_colors,id',
    ]);

    $wishlist = Wishlist::where('user_id', Auth::id())
        ->where('product_id', $request->product_id)
        ->where('color_id', $request->color_id)
        ->first();

    if ($wishlist) {
        $wishlist->delete();
        return back()->with('success', 'Product removed from wishlist successfully!');
    }

    Wishlist::create([
        'user_id'    => Auth::id(),
        'product_id' => $request->product_id,
        'color_id'   => $request->color_id,
    ]);

    return back()->with('success', 'Product added to wishlist successfully!');
}

public function remove($id)
{
    $wishlistItem = Wishlist::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $wishlistItem->delete();

    return redirect()->back()->with('success', 'Product removed from wishlist successfully!');
}


}
