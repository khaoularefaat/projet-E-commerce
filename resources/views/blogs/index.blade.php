@extends('layouts.myapp')

@section('content')


<div id="page-content">
    <!-- Page Title -->
    <div class="page section-header text-center mb-0">
        <div class="page-title">
            <div class="wrapper"><h1 class="page-width">Blogs</h1></div>
        </div>
    </div>
    <!-- End Page Title -->

    <div class="container">
        <div class="row">
            <div class="col-12 main-col">
                <div class="custom-search mb-4">
                    <form action="http://annimexweb.com/search" method="get" class="input-group search-header search" role="search">
                        <input class="search-header__input search__input input-group__field" type="search" name="q" placeholder="Search" aria-label="Search" autocomplete="off">
                        <span class="input-group__btn">
                            <button class="btnSearch" type="submit">
                                <i class="icon anm anm-search-l"></i>
                            </button>
                        </span>
                    </form>
                </div>

                <div class="blog--list-view blog--grid-load-more">
                    @foreach($blogs as $blog)
                        <div class="article"> 
                            <a class="article_featured-image">
                                <img class="blur-up lazyload" src="{{ asset($blog->path) }}" alt="{{ $blog->title }}">
                            </a>
                            <h2 class="h3">
                                <a href="blog-left-sidebar.html">{{ $blog->title }}</a>
                            </h2>
                            <ul class="publish-detail">
                                <li><i class="anm anm-user-al"></i> {{ $blog->user->name }}</li>
                                <li><i class="icon anm anm-clock-r"></i> <time datetime="{{ $blog->created_at }}">{{ $blog->created_at }}</time></li>
                            </ul>
                            <div class="rte">
                                <p>{{ $blog->description }}</p>
                            </div>

                            <div class="blog-buttons">
                                <a href="{{ route('blogs.show', $blog->id) }}" class="btn btn-secondary btn--small">
                                    Read more <i class="fa fa-caret-right"></i>
                                </a>

                                @if (Auth::check() && (Auth::user()->id == $blog->user_id || Auth::user()->type == 'admin'))
                                    <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary btn--small" onclick="return confirm('Are you sure you want to delete this blog?')">
                                            Delete
                                        </button>
                                    </form>

                                    <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-secondary btn--small">
                                        Edit
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <div class="loadmore-post mt-4">
                        <a href="#;" class="btn loadMorepost">Load More</a>
                        <a href="{{ route('blogs.create') }}" class="btn">Add</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
