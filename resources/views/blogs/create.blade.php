@extends('layouts.myapp')

@section('content')
<div id="page-content">
    <!-- Page Title -->
    <div class="page section-header text-center mb-0">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">Add Blog</h1>
            </div>
        </div>
    </div>
    <!-- End Page Title -->

    <div class="container my-5" style="max-width:600px;">
        <form action="{{ route('blogs.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <!-- Title -->
            <div class="mb-3">
                <label for="name" class="form-label">Title :</label>
                <input type="text" id="name" name="title" class="form-control" placeholder="Title" required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">Description :</label>
                <textarea id="description" name="description" class="form-control" placeholder="Description" rows="3"></textarea>
            </div>

            <!-- Upload Image -->
            <div class="mb-3">
                <label for="path" class="form-label">Change image :</label>
                <input type="file" name="path" id="path" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">Save</button>
        </form>
    </div>
</div>
@endsection
