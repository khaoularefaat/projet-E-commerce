@extends('layouts.myapp')

@section('content')
<div id="page-content">
    <!-- Page Title -->
    <div class="page section-header text-center mb-0">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">Edit Category</h1>
            </div>
        </div>
    </div>
    <!-- End Page Title -->

    <div class="container my-5" style="max-width:600px;">
        <form action="{{ route('categories.update', $category->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Category Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Category Name:</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ $category->name }}" placeholder="Product Category" required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">Description:</label>
                <textarea id="description" name="description" class="form-control" placeholder="Description" rows="3">{{ $category->description }}</textarea>
            </div>

            <!-- Current Image -->
            @if($category->path)
                <div class="mb-3 text-center">
                    <p>Current image:</p>
                    <img src="{{ asset($category->path) }}" alt="{{ $category->name }}" class="img-thumbnail" style="max-width:150px; max-height:150px;">
                </div>
            @endif

            <!-- Upload New Image -->
            <div class="mb-3">
                <label for="path" class="form-label">Change Image:</label>
                <input type="file" name="path" id="path" class="form-control">
            </div>

            <!-- Hidden Type -->
            <input type="hidden" name="type" value="{{ $category->type }}">

            <button type="submit" class="btn btn-primary w-100">Save</button>
        </form>
    </div>
</div>
@endsection
