<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use App\Models\Blog;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
{
    if (auth()->check()) {    
        $products   = Product::with(['images', 'colors.images'])->get();
        $categories = Category::all();
        $blogs      = Blog::orderBy('id', 'desc')->take(2)->get();

        return view('index', compact('products', 'categories', 'blogs'));
    } else {
        return redirect()->route('login');
    }
}

}
