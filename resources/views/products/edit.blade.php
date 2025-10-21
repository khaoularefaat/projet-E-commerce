@extends('layouts.myapp')

@section('content')
<div id="page-content">

    <!-- Page Title -->
    <div class="page section-header text-center mb-0">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">Edit Product</h1>
            </div>
        </div>
    </div>
    <!-- End Page Title -->

    <div class="container my-5" style="max-width:600px;">
        <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="category_id" value="{{ $product->categorie_id }}">
            <input type="hidden" id="hasColors" name="has_colors" value="{{ $product->has_colors ? 1 : 0 }}">

            <!-- Product Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Product Name:</label>
                <input type="text" id="name" name="name" class="form-control" 
                       value="{{ old('name', $product->name) }}" placeholder="Product Name" required>
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label for="price" class="form-label">Price:</label>
                <input type="number" id="price" name="price" class="form-control" step="0.01" 
                       value="{{ old('price', $product->price) }}" placeholder="Price" required>
            </div>

            <!-- Stock -->
            <div class="mb-3">
                <label for="stock" class="form-label">Stock:</label>
                <input type="number" id="stock" name="stock" class="form-control" 
                       value="{{ old('stock', $product->stock) }}" placeholder="Stock" required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">Description:</label>
                <textarea id="description" name="description" class="form-control" rows="3" 
                          required placeholder="Description">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Section: Colors -->
            <div id="color-section" class="p-3 border rounded mb-3" 
                 style="{{ $product->has_colors ? '' : 'display:none;' }}">
                @foreach($product->colors as $index => $color)
                    @php
                        $selectedSizes = $color->sizes->pluck('sizes')->flatten()->toArray();
                    @endphp
                    <div class="color-block mb-3">
                        <h6 class="fw-bold">Color #{{ $index + 1 }}</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label">Color Name:</label>
                                <input type="text" name="colors[{{ $index }}][name]" class="form-control" 
                                       value="{{ $color->name }}" placeholder="Color Name">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Color Code:</label>
                                <input type="color" name="colors[{{ $index }}][code]" class="form-control form-control-color" 
                                       value="{{ $color->code }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Add New Images:</label>
                                <input type="file" name="colors[{{ $index }}][images][]" class="form-control" multiple>
                                <div class="mt-2">
                                    @foreach($color->images as $img)
                                        <img src="{{ asset($img->path) }}" alt="" style="width:50px;height:50px;margin-right:5px;">
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Available Sizes:</label><br>
                                @foreach(['XS','S','M','L','XL'] as $size)
                                    <div class="form-check form-check-inline">
                                        <input type="checkbox" class="form-check-input" 
                                               name="colors[{{ $index }}][sizes][]" value="{{ $size }}"
                                               {{ in_array($size, $selectedSizes) ? 'checked' : '' }}>
                                        <label class="form-check-label">{{ $size }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeColor(this)">Delete</button>
                    </div>
                @endforeach
                <button type="button" class="btn btn-sm btn-success" onclick="addColor()">+ Add Color</button>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary w-100">Save</button>
        </form>
    </div>
</div>

{{-- JS: Dynamic Colors --}}
<script>
let colorIndex = {{ $product->colors->count() }};

function addColor() {
    const section = document.getElementById('color-section');
    const div = document.createElement('div');
    div.classList.add('color-block', 'border-top', 'pt-3', 'mt-3');
    div.innerHTML = `
        <h6 class="fw-bold">Color #${colorIndex + 1}</h6>
        <div class="row g-2">
            <div class="col-md-6">
                <label class="form-label">Color Name:</label>
                <input type="text" name="colors[${colorIndex}][name]" class="form-control" placeholder="Color Name">
            </div>
            <div class="col-md-3">
                <label class="form-label">Color Code:</label>
                <input type="color" name="colors[${colorIndex}][code]" class="form-control form-control-color" value="#000000">
            </div>
            <div class="col-md-12">
                <label class="form-label">Add New Images:</label>
                <input type="file" name="colors[${colorIndex}][images][]" class="form-control" multiple>
            </div>
            <div class="col-md-12">
                <label class="form-label">Available Sizes:</label><br>
                ${['XS','S','M','L','XL'].map(size => `
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input" name="colors[${colorIndex}][sizes][]" value="${size}">
                        <label class="form-check-label">${size}</label>
                    </div>
                `).join('')}
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeColor(this)">Delete</button>
    `;
    section.appendChild(div);
    colorIndex++;
}

function removeColor(button) {
    button.closest('.color-block').remove();
}
</script>
@endsection
