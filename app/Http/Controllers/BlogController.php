<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class BlogController extends Controller
{
 public function index()
{
    $blogs = Blog::all();
    return view('blogs.index', compact('blogs'));
}

public function edit(Blog $blog)
{
    return view('blogs.edit', compact('blog'));
}

public function create()
{
    return view('blogs.create');
}

public function show($id)
{
    $blog = Blog::findOrFail($id);
    return view('blogs.show', compact('blog'));
}

public function destroy(Blog $blog)
{
    $blog->delete();
    return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully!');
}

public function store(Request $request)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'path'        => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
    ]);

    $imagePath = $this->saveImage($request->file('path'));

    Blog::create([
        'user_id'     => Auth::id(),
        'title'       => $request->title,
        'description' => $request->description,
        'path'        => $imagePath,
    ]);

    return redirect()->route('blogs.index')->with('success', 'Blog created successfully!');
}

public function update(Request $request, Blog $blog)
{
    $data = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'path'        => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
    ]);

    if ($request->hasFile('path')) {
        $this->deleteImage($blog->path);
        $data['path'] = $this->saveImage($request->file('path'));
    }

    $blog->update($data);

    return to_route('blogs.index')->with('success', 'Blog updated successfully!');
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
