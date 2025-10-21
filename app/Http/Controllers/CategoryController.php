<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductImage;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;



class CategoryController extends Controller
{
    
    public function show($id)
{
    $category = Category::findOrFail($id);
    $products = Product::where('categorie_id', $id)
        ->where('user_id', Auth::id())
        ->with(['images', 'colors', 'sizes'])
        ->get();

    return view('categories.show', compact('products', 'category'));
}

public function index()
{
    $categories = Category::all();
    return view('categories.index', compact('categories'));
}

public function create()
{
    return view('categories.create');
}

public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'required|string',
        'path'        => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
        'type'        => 'required|boolean',
    ]);

    $imagePath = $this->saveImage($request->file('path'));

    Category::create([
        'name'        => $request->name,
        'description' => $request->description,
        'type'        => $request->type,
        'path'        => $imagePath,
    ]);

    return redirect()->route('categories.index')->with('success', 'Category created successfully!');
}

public function edit(Category $category)
{
    return view('categories.edit', compact('category'));
}

public function update(Request $request, Category $category)
{
    $data = $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'required|string',
        'path'        => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        'type'        => 'required|boolean',
    ]);

    if ($request->hasFile('path')) {
        $this->deleteImage($category->path);
        $data['path'] = $this->saveImage($request->file('path'));
    }

    $category->update($data);

    return to_route('categories.index')->with('success', 'Category updated successfully!');
}

public function destroy(Category $category)
{
    $category->delete();
    return redirect()->route('categories.index')->with('success', 'Category deleted successfully!');
}

protected function saveImage($image)
{
    $image_name = time() . '_' . $image->getClientOriginalName();
    $image->move(public_path('images'), $image_name);
    return 'images/' . $image_name;
}

public function deleteImage($image)
{
    if (file_exists(public_path('images/' . $image))) {
        unlink(public_path('images/' . $image));
    }
}

    
}
