@extends('layouts.myapp')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css?family=Merriweather|Open+Sans');

.container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    padding: 40px;
}

.square {
    width: 300px;
    background: white;
    border-radius: 4px;
    box-shadow: 0px 10px 30px #D9DBDF;
    transition: all 0.3s ease; 
    overflow: hidden;
}

.square:hover {
    transform: translate(10px, -10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
}

.square img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.square .h1 {
    margin: 15px;
    font-family: 'Merriweather', serif;
    font-size: 20px;
}

.square p {
    text-align: justify;
    margin: 0 15px 15px 15px;
    font-family: 'Open Sans', sans-serif;
    font-size: 12px;
    color: #555;
    line-height: 18px;
}

.button {
    background-color: #3EDD84;
    color: white;
    padding: 8px 14px;
    border-radius: 3px;
    text-align: center;
    text-decoration: none;
    font-size: 12px;
    cursor: pointer;
    font-family: 'Merriweather';
    display: inline-block;
    margin: 10px 15px 15px 15px;
}
</style>

<div id="page-content">
    <div class="page section-header text-center">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">List of Categories</h1>
            </div>
        </div>
    </div>

    @if(auth()->user()->type === 'admin')
        <div class="filters-toolbar-wrapper">
            <div class="row">
                <div class="col-12 text-center">
                    <a href="{{ route('categories.create') }}" class="btn btn-primary">
                        + Add Category
                    </a>
                </div>
            </div>
        </div>
    @endif

    <div class="container">
        @foreach($categories as $category)
            <div class="square">
                <a href="{{ auth()->user()->type === 'admin' ? route('categories.edit',$category->id) : route('categories.show',$category->id) }}">
                    <img src="{{ asset($category->path) }}" alt="{{ $category->name }}">
                </a>
                <div class="h1">{{ $category->name }}</div>
                <p>{{ $category->description }}</p>

                @if(auth()->user()->type === 'admin')
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button" onclick="return confirm('Are you sure you want to delete this Category?')">Delete</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
</div>

@endsection
