<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductInquiry;
use Illuminate\Support\Facades\Auth;

class ProductInquiryController extends Controller
{
public function index()
{
    $user = Auth::user();
    $products = $user->products()->with('inquiries')->get();
    $inquiries = $products->pluck('inquiries')->flatten();

    return view('inquiries.index', compact('inquiries'));
}

public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'name'       => 'required|string|max:255',
        'email'      => 'required|email|max:255',
        'phone'      => 'required|string|max:20',
        'message'    => 'required|string|max:1000',
    ]);

    ProductInquiry::create([
        'user_id'    => Auth::id(),
        'product_id' => $request->product_id,
        'name'       => $request->name,
        'email'      => $request->email,
        'phone'      => $request->phone,
        'message'    => $request->message,
    ]);

    return back()->with('success', 'Inquiry created successfully!');
}

public function destroy(ProductInquiry $inquiry)
{
    $inquiry->delete();
    return back()->with('success', 'Inquiry deleted successfully.');
}

}
