<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
{
    $user = Auth::user();
    $products = $user->products()->with('reviews')->get();
    $reviews = $products->pluck('reviews')->flatten();

    return view('reviews.index', compact('reviews'));
}

public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required',
        'phone'      => 'required|string|max:20',
        'title'      => 'required|string|max:1000',
        'comment'    => 'required|string|max:1000',
    ]);

    Review::create([
        'user_id'    => Auth::id(),
        'product_id' => $request->product_id,
        'phone'      => $request->phone,
        'title'      => $request->title,
        'comment'    => $request->comment,
    ]);

    return back()->with('success', 'Review created successfully!');
}

public function destroy(Review $review)
{
    $review->delete();
    return back()->with('success', 'Review deleted successfully!');
}

}
