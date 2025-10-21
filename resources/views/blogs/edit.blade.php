@extends('layouts.myapp')

@section('content')
<div id="page-content">
    <!-- Page Title -->
    <div class="page section-header text-center mb-0">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">Edit Blog</h1>
            </div>
        </div>
    </div>
    <!-- End Page Title -->

    <div class="container my-5" style="max-width:600px;">
        <form action="{{ route('blogs.update', $blog->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="mb-3">
                <label for="name" class="form-label">Title :</label>
                <input type="text" id="name" name="title" class="form-control" value="{{ $blog->title }}" placeholder="Title" required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">Description :</label>
                <textarea id="description" name="description" class="form-control" placeholder="Description" rows="3">{{ $blog->description }}</textarea>
            </div>

            <!-- Current Image -->
            @if($blog->path)
                <div class="mb-3 text-center">
                    <p>Current image :</p>
                    <img src="{{ asset($blog->path) }}" alt="{{ $blog->title }}" class="img-thumbnail" style="max-width:150px; max-height:150px;">
                </div>
            @endif

            <!-- Upload New Image -->
            <div class="mb-3">
                <label for="path" class="form-label">Change image :</label>
                <input type="file" name="path" id="path" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">Save</button>
        </form>
    </div>
</div>
@endsection
