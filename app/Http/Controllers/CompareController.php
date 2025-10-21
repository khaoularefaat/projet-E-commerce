<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductImage;
use App\Models\ProductSize;
use App\Models\Wishlist;
use App\Models\Compare;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CompareController extends Controller
{
   public function index()
{
    $user = Auth::user();
    $compares = Compare::with('product.images')
        ->where('user_id', $user->id)
        ->get();

    return view('compares.index', compact('compares'));
}

public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'color_id'   => 'nullable|exists:product_colors,id',
    ]);

    $compare = Compare::where('user_id', Auth::id())
        ->where('product_id', $request->product_id)
        ->where('color_id', $request->color_id)
        ->first();

    if ($compare) {
        return back()->with('success', 'Product removed from compare successfully!');
    } else {
        Compare::create([
            'user_id'    => Auth::id(),
            'product_id' => $request->product_id,
            'color_id'   => $request->color_id,
        ]);
        return back()->with('success', 'Product added to compare successfully!');
    }
}

public function remove($id)
{
    $compareItem = Compare::where('id', $id)
        ->where('user_id', Auth::id())
        ->first();

    $compareItem->delete();

    return redirect()->back()->with('success', 'Product removed from compare successfully!');
}


}
