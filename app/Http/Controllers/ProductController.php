<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use App\Models\ProductSize;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;

class ProductController extends Controller
{
public function index()
{
    $products = Product::with(['images', 'colors.images'])->get();
    return view('products.index', compact('products'));
}

public function show($id)
{
    $products = Product::with(['images', 'colors.images'])->get();
    $product = Product::with('category', 'images', 'colors', 'sizes')->findOrFail($id);
    return view('products.show', compact('product', 'products'));
}

public function create(Category $category)
{
    return view('products.create', compact('category'));
}

public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|numeric|min:0',
        'stock'       => 'required|integer|min:0',
        'description' => 'nullable|string',
        'category_id' => 'required|exists:categories,id',
    ]);

    $product = Product::create([
        'name'        => $request->name,
        'price'       => $request->price,
        'stock'       => $request->stock,
        'description' => $request->description,
        'has_colors'  => $request->has('has_colors') ? 1 : 0,
        'categorie_id'=> $request->category_id,
        'user_id'     => Auth::id(),
    ]);

    if ($product->has_colors && $request->colors) {
        foreach ($request->colors as $colorData) {
            $color = $product->colors()->create([
                'name' => $colorData['name'],
                'code' => $colorData['code'],
            ]);

            if (!empty($colorData['images'])) {
                foreach ($colorData['images'] as $img) {
                    $path = $this->saveImage($img);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'color_id'   => $color->id,
                        'path'       => $path,
                    ]);
                }
            }

            if (!empty($colorData['sizes'])) {
                $color->sizes()->create([
                    'product_id' => $product->id,
                    'color_id'   => $color->id,
                    'sizes'      => $colorData['sizes'],
                ]);
            }
        }
    } else {
        if ($request->hasFile('product_images')) {
            foreach ($request->file('product_images') as $img) {
                $path = $this->saveImage($img);
                $product->images()->create(['path' => $path]);
            }
        }

        if ($request->filled('product_sizes')) {
            $product->sizes()->create([
                'sizes'    => $request->product_sizes,
                'color_id' => null,
            ]);
        }
    }

    return redirect()->route('categories.show', $request->category_id)
                     ->with('success', 'Product created successfully!');
}

public function edit(Product $product)
{
    $product->images = $product->images->filter(fn($img) => $img !== null);

    foreach ($product->colors as $color) {
        $color->images = $color->images->filter(fn($img) => $img !== null);
    }

    return view('products.edit', compact('product'));
}

public function update(Request $request, Product $product)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|numeric|min:0',
        'stock'       => 'required|integer|min:0',
        'description' => 'nullable|string',
        'category_id' => 'required|exists:categories,id',
    ]);

    $product->update([
        'name'        => $request->name,
        'price'       => $request->price,
        'stock'       => $request->stock,
        'description' => $request->description,
        'has_colors'  => $request->has('has_colors') ? 1 : 0,
        'categorie_id'=> $request->category_id,
    ]);

    if ($product->has_colors && $request->colors) {
        $product->colors()->delete();

        foreach ($request->colors as $colorData) {
            $color = $product->colors()->create([
                'name' => $colorData['name'],
                'code' => $colorData['code'],
            ]);

            if (!empty($colorData['images'])) {
                foreach ($colorData['images'] as $img) {
                    $path = $this->saveImage($img);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'color_id'   => $color->id,
                        'path'       => $path,
                    ]);
                }
            }

            if (!empty($colorData['sizes'])) {
                $color->sizes()->create([
                    'product_id' => $product->id,
                    'color_id'   => $color->id,
                    'sizes'      => $colorData['sizes'],
                ]);
            }
        }
    } else {
        if ($request->hasFile('product_images')) {
            foreach ($request->file('product_images') as $img) {
                $path = $this->saveImage($img);
                $product->images()->create(['path' => $path]);
            }
        }

        if ($request->filled('product_sizes')) {
            $product->sizes()->updateOrCreate(
                ['color_id' => null, 'product_id' => $product->id],
                ['sizes' => $request->product_sizes]
            );
        }
    }

    return redirect()->route('categories.show', $product->categorie_id)
                     ->with('success', 'Product updated successfully!');
}

public function destroy(Product $product)
{
    $product->delete();
    return redirect()->back()->with('success', 'Product deleted successfully!');
}

protected function saveImage($image)
{
    $image_name = time() . '_' . $image->getClientOriginalName();
    $image->move(public_path('images'), $image_name);
    return 'images/' . $image_name;
}

}
