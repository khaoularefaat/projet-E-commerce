@extends('layouts.myapp')

@section('content')

<div id="page-content">
    <!-- Page Title -->
    <div class="page section-header text-center mb-0">
        <div class="page-title">
            <div class="wrapper"><h1 class="page-width">{{ $blog->title }}</h1></div>
        </div>
    </div>

    <!-- Breadcrumb -->
    

    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-12 main-col">
                <div class="blog--list-view blog--grid-load-more">
                    <div class="article">
                        <!-- Article Image -->
                        @if($blog->path)
                            <a class="article_featured-image">
                                <img class="blur-up lazyload" src="{{ asset($blog->path) }}" alt="{{ $blog->title }}">
                            </a>
                        @endif

                        <h2 class="h3">{{ $blog->title }}</h2>

                        <ul class="publish-detail">
                            <li><i class="anm anm-user-al"></i> {{ $blog->user->name }}</li>
                            <li><i class="icon anm anm-clock-r"></i> <time datetime="{{ $blog->created_at }}">{{ $blog->created_at->format('d M Y') }}</time></li>
                        </ul>

                        <div class="rte">
                            <p>{{ $blog->description }}</p>
                        </div>

                        <!-- Blog Buttons -->
                        @if (Auth::check() && (Auth::user()->id == $blog->user_id || Auth::user()->type == 'admin'))
                            <div class="blog-buttons">
                                <!-- Edit -->
                                <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-secondary btn--small">Edit</a>

                                <!-- Delete -->
                                <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-secondary btn--small" onclick="return confirm('Are you sure you want to delete this blog?')">Delete</button>
                                </form>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
            <!-- End Main Content -->
        </div>
    </div>
</div>
@endsection
